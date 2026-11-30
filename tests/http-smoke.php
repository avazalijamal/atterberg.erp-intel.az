<?php
declare(strict_types=1);

// Run against a fresh, disposable local database with two seeded test accounts.
$base = $argv[1] ?? 'http://127.0.0.1:8000';
$password = getenv('LAB_SMOKE_PASSWORD') ?: throw new RuntimeException('Set LAB_SMOKE_PASSWORD.');
$suffix = bin2hex(random_bytes(4));
$requestKey = sprintf('%s-%s-4%s-a%s-%s', $suffix, bin2hex(random_bytes(2)),
    substr(bin2hex(random_bytes(2)),1), substr(bin2hex(random_bytes(2)),1), bin2hex(random_bytes(6)));
$cookie = [];
$csrf = '';
function callApi(string $method, string $path, ?array $data = null, int $expected = 200): mixed
{
    global $base, $cookie, $csrf;
    $headers = ['Accept: application/json', 'Content-Type: application/json', 'X-CSRF-TOKEN: '.$csrf];
    if ($cookie) $headers[] = 'Cookie: '.implode('; ', $cookie);
    $context = stream_context_create(['http'=>[
        'method'=>$method, 'header'=>implode("\r\n",$headers), 'ignore_errors'=>true,
        'content'=>$data === null ? '' : json_encode($data,JSON_THROW_ON_ERROR), 'timeout'=>15,
    ]]);
    $raw = file_get_contents($base.'/api'.$path,false,$context);
    $responseHeaders = http_get_last_response_headers();
    if (!preg_match('/\b(\d{3})\b/',$responseHeaders[0] ?? '',$match) || (int)$match[1] !== $expected) {
        throw new RuntimeException("$method $path expected $expected, got ".($responseHeaders[0] ?? 'no response').': '.substr((string)$raw,0,400));
    }
    foreach ($responseHeaders as $header) {
        if (preg_match('/^Set-Cookie: ([^=]+)=([^;]*)/i',$header,$parts)) $cookie[$parts[1]] = $parts[1].'='.$parts[2];
    }
    if ($expected === 200 && in_array($path,['/session','/login','/logout'],true)) {
        $json = json_decode($raw,true,flags:JSON_THROW_ON_ERROR);
        $csrf = $json['csrf'];
        return $json;
    }

    return str_contains($path,'/reports/') && !str_ends_with($path,'/json') ? $raw : json_decode($raw,true,flags:JSON_THROW_ON_ERROR);
}
function login(string $role): void
{
    global $password;
    callApi('GET','/session');
    callApi('POST','/login',['email'=>$role.'@example.test','password'=>$password]);
}
function assertTrue(bool $condition,string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}
callApi('GET','/tests',expected:401);
callApi('GET','/session');
$savedCsrf = $csrf;
$csrf = '';
callApi('POST','/login',['email'=>'admin@example.test','password'=>$password],419);
$csrf = $savedCsrf;
login('admin');
$project = callApi('POST','/projects',['code'=>'P-'.$suffix,'name'=>'Etalon'],201);
$borehole = callApi('POST','/boreholes',['code'=>'BH01','project_id'=>$project['id']],201);
$sample = callApi('POST','/samples',['code'=>'S-'.$suffix,'borehole_id'=>$borehole['id'],'depth_from'=>5,'depth_to'=>6],201);
$equipment = callApi('POST','/equipment',['code'=>'EQ-'.$suffix,'name'=>'Cone','calibrated_at'=>'2026-01-01','valid_until'=>'2026-12-31'],201);
$test = [
    'sample_id'=>$sample['id'],'equipment_id'=>$equipment['id'],'tested_at'=>'2026-06-01','method'=>'cone80','mode'=>'calculate',
    'request_key'=>$requestKey,
    'measurements'=>[
        'll'=>array_map(fn ($x)=>['x'=>$x,'m0'=>10,'m1'=>30+.2*($x+20),'m2'=>30],[12,16,20,24,28]),
        'pl'=>[['m0'=>10,'m1'=>34.2,'m2'=>30],['m0'=>10,'m1'=>34.6,'m2'=>30]],
        'natural'=>28,
        'metadata'=>['preparation'=>'wet','sieve_size'=>.425,'observation'=>'Etalon ölçmə'],
    ],
];
$created = callApi('POST','/tests',$test,201);
$id = $created['id'];
assertTrue(abs($created['result']['LL']-40)<1e-9,'Unexpected LL');
assertTrue(callApi('POST','/tests',$test)['id']===$id,'Idempotency failed');
$modified = $test;
$modified['tested_at'] = '2026-06-02';
callApi('POST','/tests',$modified,409);
callApi('POST',"/tests/$id/review",['version'=>1,'reason'=>'Review'],403);
callApi('POST','/logout');
login('engineer');
$reviewed = callApi('POST',"/tests/$id/review",['version'=>1,'reason'=>'Review']);
assertTrue($reviewed['status']==='reviewed','Review failed');
callApi('POST',"/tests/$id/approve",['version'=>1,'reason'=>'Approval'],409);
$approved = callApi('POST',"/tests/$id/approve",['version'=>2,'reason'=>'Approval']);
assertTrue($approved['status']==='approved','Approval failed');
callApi('PUT',"/tests/$id",$test + ['version'=>3,'reason'=>'Blocked update'],409);
foreach (['pdf'=>'%PDF','excel'=>'PK','csv'=>"\xEF\xBB\xBF"] as $format=>$signature) {
    assertTrue(str_starts_with(callApi('GET',"/reports/$id/$format"),$signature), "$format export failed");
}
$revision = callApi('POST',"/tests/$id/revise",['reason'=>'Repeat'],201);
assertTrue($revision['revision']===2 && $revision['status']==='draft','Revision failed');
assertTrue(callApi('GET',"/tests/$id")['status']==='approved','Approved record changed');
assertTrue(callApi('GET',"/tests/$id/audit")['total']===3,'Audit trail incomplete');
assertTrue(callApi('GET','/analysis?borehole_id='.$borehole['id'])['rows'][0]['zone']==='CL','Analysis result missing');
callApi('POST','/logout');
login('viewer');
callApi('POST','/tests',$test,403);
assertTrue(callApi('GET',"/tests/$id")['status']==='approved','Viewer cannot read test');
echo "HTTP smoke test passed.\n";
