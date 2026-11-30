<?php
namespace App\Http;

use Illuminate\Http\Request;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class CatalogController
{
    public function index(Request $request, string $collection)
    {
        $query = DB::table($collection)->orderByDesc("$collection.id");
        if ($collection === 'samples') {
            $query->join('boreholes', 'samples.borehole_id', '=', 'boreholes.id')
                ->join('projects','boreholes.project_id','=','projects.id')
                ->select('samples.*','boreholes.code as borehole_code','projects.name as project_name');
            if ($request->filled('borehole_id')) $query->where('samples.borehole_id', $request->integer('borehole_id'));
        }
        if ($collection === 'boreholes' && $request->filled('project_id')) $query->where('project_id', $request->integer('project_id'));
        if ($request->filled('q')) $query->where("$collection.code", 'like', '%'.mb_substr($request->string('q')->value(),0,100).'%');
        return $query->paginate(30);
    }

    public function store(Request $request, string $collection)
    {
        abort_unless(in_array($request->user()->role, $collection === 'equipment' ? ['admin'] : ['admin','technician','engineer'], true), 403);
        $rules = match ($collection) {
            'projects' => [
                'name' => 'required|string|max:160',
                ...array_fill_keys(['client','contractor','laboratory','address','contract','engineer'], 'nullable|string|max:255'),
                'project_date' => 'nullable|date_format:Y-m-d',
            ],
            'boreholes' => [
                'project_id' => 'required|integer|exists:projects,id',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
            ],
            'samples' => [
                'borehole_id' => 'required|integer|exists:boreholes,id',
                'depth_from' => 'required|numeric|between:0,999999',
                'depth_to' => 'required|numeric|gte:depth_from|between:0,999999',
                'description' => 'nullable|string|max:4000',
                'sample_type' => 'nullable|string|max:100',
                'sampled_at' => 'nullable|date_format:Y-m-d',
                'received_at' => 'nullable|date_format:Y-m-d',
            ],
            'equipment' => [
                'name' => 'required|string|max:120',
                'calibrated_at' => 'required|date_format:Y-m-d',
                'valid_until' => 'required|date_format:Y-m-d|after_or_equal:calibrated_at',
            ],
        };
        $unique = Rule::unique($collection);
        if ($collection === 'boreholes') $unique->where('project_id', $request->integer('project_id'));
        $data = $request->validate($rules + ['code' => ['required','string','max:50',$unique]]);
        if ($collection === 'projects') $data['created_by'] = $request->user()->id;
        try {
            $id = DB::table($collection)->insertGetId($data + ['created_at' => now(), 'updated_at' => now()]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['code'=>'E012: Bu kod artıq mövcuddur.']);
        }
        return response()->json(DB::table($collection)->find($id), 201);
    }
}
