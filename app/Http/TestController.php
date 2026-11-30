<?php
namespace App\Http;

use App\Domain\Calculator;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class TestController
{
    public function __construct(private readonly Calculator $calculator) {}

    public function index(Request $request)
    {
        $query = DB::table('tests')->join('samples','samples.id','=','tests.sample_id')
            ->join('boreholes','boreholes.id','=','samples.borehole_id')
            ->select('tests.*','samples.code as sample_code','samples.depth_from','samples.depth_to','boreholes.code as borehole_code')
            ->orderByDesc('tests.id');
        if ($request->filled('q')) $query->where('samples.code','like','%'.mb_substr($request->string('q')->value(),0,100).'%');
        foreach (['status','method'] as $field) {
            if ($request->filled($field)) $query->where("tests.$field", $request->string($field)->value());
        }
        if ($request->filled('borehole_id')) $query->where('samples.borehole_id',$request->integer('borehole_id'));
        return $query->paginate(30)->through($this->decode(...));
    }

    public function dashboard()
    {
        return [
            'projects' => DB::table('projects')->count(),
            'samples' => DB::table('samples')->count(),
            'pending' => DB::table('tests')->whereIn('status',['draft','calculated'])->count(),
            'completed' => DB::table('tests')->whereIn('status',['reviewed','approved'])->count(),
        ];
    }

    public function analysis(Request $request): array
    {
        $filters = $request->validate([
            'borehole_id'=>'nullable|integer|min:1',
            'method'=>['nullable',Rule::in(Calculator::METHODS)],
            'from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d',
        ]);
        $query = DB::table('tests')->join('samples','samples.id','=','tests.sample_id')
            ->whereNotNull('tests.result')
            ->whereNotExists(fn ($q) => $q->selectRaw('1')->from('tests as successor')
                ->whereColumn('successor.previous_id','tests.id')->whereNotNull('successor.result'))
            ->orderByDesc('tests.tested_at')->orderByDesc('tests.id');
        if (isset($filters['borehole_id'])) $query->where('samples.borehole_id',$filters['borehole_id']);
        if (isset($filters['method'])) $query->where('tests.method',$filters['method']);
        if (isset($filters['from'])) $query->where('tests.tested_at','>=',$filters['from']);
        if (isset($filters['to'])) $query->where('tests.tested_at','<=',$filters['to']);
        $rows = $query->limit(501)->get(['samples.code','samples.depth_from','samples.depth_to','tests.result']);
        return ['truncated'=>$rows->count() > 500,'rows'=>$rows->take(500)->map(function ($row) {
            $values = json_decode($row->result,true,flags:JSON_THROW_ON_ERROR);
            unset($row->result);
            return (array)$row + array_intersect_key($values,array_flip(['LL','PL','PI','zone']));
        })->values()];
    }

    public function preview(Request $request)
    {
        $data = $request->validate(['method' => ['required',Rule::in(Calculator::METHODS)]] + MeasurementInput::rules());
        $method = $data['method'];
        unset($data['method']);
        return $this->calculate($method, $data);
    }

    public function store(Request $request)
    {
        $this->writer($request);
        $data = $this->testData($request) + $request->validate(['request_key'=>'required|uuid']);
        $user = $request->user()->id;

        return DB::transaction(function () use ($data, $user) {
            DB::table('users')->where('id',$user)->lockForUpdate()->first();
            $hash = hash('sha256', json_encode($data, JSON_THROW_ON_ERROR));
            $existing = DB::table('tests')->where(['created_by'=>$user,'request_key'=>$data['request_key']])->first();
            if ($existing) {
                abort_unless(hash_equals($existing->request_hash,$hash),409,'Bu sorğu açarı artıq istifadə olunub.');
                return response()->json($this->decode($existing));
            }
            $id = DB::table('tests')->insertGetId($this->serialise($data) + [
                'created_by'=>$user,'request_key'=>$data['request_key'],'request_hash'=>$hash,'created_at'=>now(),'updated_at'=>now(),
            ]);
            $row = $this->decode(DB::table('tests')->find($id));
            $this->audit($user,'create',null,$row);
            return response()->json($row,201);
        }, 3);
    }

    public function show(int $id)
    {
        return $this->decode(DB::table('tests')->find($id) ?? abort(404));
    }

    public function update(Request $request, int $id)
    {
        $this->writer($request);
        $data = $this->testData($request);
        $change = $request->validate(['version'=>'required|integer|min:1','reason'=>'required|string|max:500']);
        return $this->mutate($request,$id,$change,'update',function ($row) use ($data) {
            abort_unless(in_array($row->status,['draft','calculated'],true),409,'Yoxlanmış sınaq üçün yeni reviziya yaradın.');
            return $this->serialise($data);
        });
    }

    public function transition(Request $request, int $id, string $action)
    {
        $role = $request->user()->role;
        abort_unless(in_array($role, ['admin','engineer'], true),403);
        $data = $request->validate(['version'=>'required|integer|min:1','reason'=>'required|string|max:500']);
        return $this->mutate($request,$id,$data,$action,function ($row) use ($action,$request) {
            abort_if((int)$row->created_by === (int)$request->user()->id,403,'Sınağı başqa mühəndis yoxlamalıdır.');
            if ($action === 'review') {
                abort_unless($row->status === 'calculated',409);
                return ['status'=>'reviewed'];
            }
            abort_unless($row->status === 'reviewed',409);
            $equipment = $row->equipment_id ? DB::table('equipment')->find($row->equipment_id) : null;
            abort_unless($equipment && $equipment->calibrated_at <= $row->tested_at && $equipment->valid_until >= $row->tested_at,
                422,'E013: Sınaq tarixində etibarlı kalibrləmə tələb olunur.');
            abort_if(!empty($row->result['warnings']),422,'QA xəbərdarlıqlarını həll edin və yeni reviziya yaradın.');
            return ['status'=>'approved'];
        });
    }

    public function revise(Request $request, int $id)
    {
        $this->writer($request);
        $data = $request->validate(['reason'=>'required|string|max:500']);
        return DB::transaction(function () use ($request,$id,$data) {
            $old = $this->decode(DB::table('tests')->lockForUpdate()->find($id) ?? abort(404));
            abort_unless(in_array($old->status,['reviewed','approved'],true),409);
            abort_if(DB::table('tests')->where('previous_id',$id)->exists(),409,'Yeni reviziya artıq mövcuddur.');
            $new = [
                'sample_id'=>$old->sample_id,'tested_at'=>$old->tested_at,'method'=>$old->method,
                'equipment_id'=>$old->equipment_id,'standard_id'=>$old->standard_id,'measurements'=>json_encode($old->measurements,JSON_THROW_ON_ERROR),
                'created_by'=>$request->user()->id,'request_key'=>(string) \Illuminate\Support\Str::uuid(),
                'request_hash'=>hash('sha256',(string)$id),'previous_id'=>$id,'revision'=>$old->revision + 1,
                'status'=>'draft','created_at'=>now(),'updated_at'=>now(),
            ];
            $row = $this->decode(DB::table('tests')->find(DB::table('tests')->insertGetId($new)));
            $this->audit($request->user()->id,'revise',$old,$row,$data['reason']);
            return response()->json($row,201);
        }, 3);
    }

    public function auditTrail(int $id)
    {
        $this->show($id);
        return DB::table('audit_logs')->join('users','users.id','=','audit_logs.user_id')
            ->where('test_id',$id)->orderByDesc('audit_logs.id')->paginate(20,['audit_logs.*','users.name as user_name']);
    }

    private function testData(Request $request): array
    {
        $data = $request->validate([
            'sample_id'=>'required|integer|exists:samples,id',
            'equipment_id'=>'nullable|integer|exists:equipment,id',
            'tested_at'=>'required|date_format:Y-m-d',
            'method'=>['required',Rule::in(Calculator::METHODS)],
            'mode'=>'required|in:draft,calculate',
            'measurements'=>'present|array:ll,pl,pl_status,natural,natural_masses,clay,sieve10,sieve40,sieve200,shrinkage,metadata',
        ] + MeasurementInput::rules('measurements.'));
        return $data;
    }

    private function serialise(array $data): array
    {
        $result = $data['mode'] === 'calculate' ? $this->calculate($data['method'],$data['measurements']) : null;
        if ($result !== null && count(array_filter([$result['LL'],$result['PL'],$result['SL'],$result['natural']],fn ($value) => $value !== null)) === 0 && $result['pl_status'] !== 'np') {
            throw ValidationException::withMessages(['measurements'=>'E014: Hesablamaq üçün ölçmə daxil edin.']);
        }
        unset($data['mode'],$data['request_key']);
        return array_merge($data, [
            'measurements'=>json_encode($data['measurements'],JSON_THROW_ON_ERROR),
            'result'=>$result === null ? null : json_encode($result,JSON_THROW_ON_ERROR),
            'status'=>$result === null ? 'draft' : 'calculated',
        ]);
    }

    private function mutate(Request $request, int $id, array $data, string $action, callable $changes)
    {
        return DB::transaction(function () use ($request,$id,$data,$action,$changes) {
            $before = $this->decode(DB::table('tests')->lockForUpdate()->find($id) ?? abort(404));
            abort_unless((int)$before->version === (int)$data['version'],409,'Qeyd dəyişib. Yenidən açın.');
            DB::table('tests')->where('id',$id)->update($changes($before) + ['version'=>$before->version + 1,'updated_at'=>now()]);
            $after = $this->decode(DB::table('tests')->find($id));
            $this->audit($request->user()->id,$action,$before,$after,$data['reason']);
            return response()->json($after);
        }, 3);
    }

    private function calculate(string $method,array $values): array
    {
        try {
            return $this->calculator->calculate($method,$values);
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['measurements'=>$exception->getMessage()]);
        }
    }

    private function writer(Request $request): void
    {
        abort_unless(in_array($request->user()->role,['admin','technician','engineer'],true),403);
    }

    private function decode(object $row): object
    {
        $row->measurements = json_decode($row->measurements,true,flags:JSON_THROW_ON_ERROR);
        $row->result = $row->result === null ? null : json_decode($row->result,true,flags:JSON_THROW_ON_ERROR);
        unset($row->request_key,$row->request_hash);
        return $row;
    }

    private function audit(int $user,string $action,?object $before,object $after,?string $reason = null): void
    {
        DB::table('audit_logs')->insert([
            'test_id'=>$after->id,'user_id'=>$user,'action'=>$action,'revision'=>$after->revision,'reason'=>$reason,
            'before'=>$before === null ? null : json_encode($before,JSON_THROW_ON_ERROR),
            'after'=>json_encode($after,JSON_THROW_ON_ERROR),'created_at'=>now(),
        ]);
    }
}
