<?php
namespace App\Http;

use Dompdf\Dompdf;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

final class ReportController
{
    public function download(int $id, string $format)
    {
        $test = DB::table('tests')->join('samples','samples.id','=','tests.sample_id')
            ->join('boreholes','boreholes.id','=','samples.borehole_id')
            ->join('projects','projects.id','=','boreholes.project_id')
            ->join('users','users.id','=','tests.created_by')
            ->where('tests.id',$id)->first(['tests.id','tests.method','tests.status','tests.revision','tests.measurements',
                'tests.result','tests.tested_at','samples.code as sample','samples.depth_from','samples.depth_to',
                'boreholes.code as borehole','projects.name as project','users.name as technician']);
        abort_if($test === null,404);
        $test->measurements = json_decode($test->measurements,true,flags:JSON_THROW_ON_ERROR);
        $test->result = $test->result ? json_decode($test->result,true,flags:JSON_THROW_ON_ERROR) : null;
        $file = "ATL-$id-R$test->revision";
        $rows = [
            ['Atterberg Lab Pro', 'QARALAMA'],
            ['Protokol', $file], ['Layihə', $test->project], ['Quyu', $test->borehole], ['Nümunə', $test->sample],
            ['Dərinlik (m)', "{$test->depth_from}–{$test->depth_to}"], ['Tarix',$test->tested_at],
            ['Metod',$test->method], ['Profil','internal-draft-v1'], ['Laborant',$test->technician],
            ['Hazırlıq', (['wet'=>'Yaş','dry'=>'Quru'])[$test->measurements['metadata']['preparation'] ?? ''] ?? null],
            ['Hazırlıq ələyi (mm)',$test->measurements['metadata']['sieve_size'] ?? null],
            ['Müşahidə',$test->measurements['metadata']['observation'] ?? null],
            ['Göstərici','Nəticə'],
        ];
        foreach (['LL','PL','SL','PI','LI','CI','FI','TI','A','zone'] as $field) {
            $rows[] = [$field, $test->result[$field] ?? null];
        }
        $rows[] = ['Təbii nəmlik (%)', $test->result['natural'] ?? null];
        $rows[] = ['AASHTO', $test->result['aashto']['group'] ?? null];
        foreach ($test->result['warnings'] ?? [] as $warning) $rows[] = ['QA', $warning];
        $measurementStart = count($rows);
        $rows[] = ['Ölçmə','Qab','X','M₀ (g)','M₁ (g)','M₂ (g)','w (%)','Xaric edilib','Səbəb'];
        $formulas = [];
        foreach (['ll','pl','natural_masses'] as $section) {
            $points = $test->measurements[$section] ?? [];
            if ($section === 'natural_masses' && $points) $points = [$points];
            foreach ($points as $point) {
                $water = $point['m2'] > $point['m0'] && $point['m1'] >= $point['m2'] ? 100 * ($point['m1']-$point['m2'])/($point['m2']-$point['m0']) : null;
                $rows[] = [strtoupper($section),$point['cup'] ?? '',isset($point['x']) ? (float)$point['x'] : null,
                    (float)$point['m0'],(float)$point['m1'],(float)$point['m2'],$water,
                    empty($point['excluded']) ? '' : 'Bəli',$point['reason'] ?? ''];
                if ($water !== null) $formulas[] = count($rows);
            }
        }
        foreach ($test->measurements['shrinkage'] ?? [] as $key => $value) $rows[] = ["SL · $key",(float)$value];
        if ($format === 'json') {
            return response()->json($test,headers:['Content-Disposition'=>"attachment; filename=\"$file.json\""]);
        }
        if ($format === 'pdf') {
            $pdf = new Dompdf();
            $pdf->loadHtml(view('report', [
                'summary'=>array_chunk(array_slice($rows,2,$measurementStart-2),2),
                'measurements'=>array_slice($rows,$measurementStart),
                'file'=>$file,
            ])->render(), 'UTF-8');
            $pdf->setPaper('A4','landscape');
            $pdf->render();
            return response($pdf->output(),200,['Content-Type'=>'application/pdf','Content-Disposition'=>"attachment; filename=\"$file.pdf\""]);
        }
        if ($format === 'excel') {
            return response()->streamDownload(function () use ($rows,$formulas) {
                $book = new Spreadsheet();
                $sheet = $book->getActiveSheet();
                $sheet->setTitle('Atterberg');
                foreach ($rows as $i => $row) {
                    foreach ($row as $j => $value) {
                        if ($value === null) continue;
                        $sheet->setCellValueExplicit([$j+1,$i+1], $value, is_numeric($value) && !is_string($value) ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING);
                    }
                }
                foreach ($formulas as $i) $sheet->setCellValueExplicit("G$i","=100*(E$i-F$i)/(F$i-D$i)",DataType::TYPE_FORMULA);
                $sheet->getColumnDimension('A')->setWidth(22);
                $sheet->getColumnDimension('B')->setWidth(58);
                (new Xlsx($book))->save('php://output');
            },"$file.xlsx",['Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
        }
        return response()->streamDownload(function () use ($rows) {
            $output = fopen('php://output','wb');
            fwrite($output,"\xEF\xBB\xBF");
            foreach ($rows as $row) {
                $safe = array_map(fn ($cell) => is_string($cell) && preg_match('/^\s*[=+@-]|^[\t\r\n]/u',$cell) ? "'".$cell : $cell,$row);
                fputcsv($output,$safe,',','"','');
            }
            fclose($output);
        },"$file.csv",['Content-Type'=>'text/csv; charset=UTF-8']);
    }
}
