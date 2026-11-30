<?php
declare(strict_types=1);

require __DIR__.'/../app/Domain/RoadClassification.php';
require __DIR__.'/../app/Domain/Calculator.php';

use App\Domain\Calculator;

$calculator = new Calculator();
$assertions = 0;
function near(float $expected, mixed $actual, float $delta = 1e-8): void
{
    same(true, is_numeric($actual) && abs($expected - $actual) <= $delta);
}
function same(mixed $expected, mixed $actual): void
{
    global $assertions;
    if ($expected !== $actual) {
        throw new RuntimeException('Expected '.var_export($expected,true).', received '.var_export($actual,true));
    }
    $assertions++;
}
function point(float $water): array
{
    return ['m0'=>10,'m1'=>30 + .2 * $water,'m2'=>30];
}
function error(string $code, callable $operation): void
{
    try {
        $operation();
    } catch (DomainException $exception) {
        same(true, str_starts_with($exception->getMessage(),$code));
        return;
    }
    throw new RuntimeException('Expected '.$code);
}

near(40,$calculator->moisture(['m0'=>12,'m1'=>40,'m2'=>32]));
near(150,$calculator->moisture(point(150)));
error('E002',fn () => $calculator->moisture(['m0'=>10,'m1'=>25,'m2'=>30]));
error('E003',fn () => $calculator->moisture(['m0'=>10,'m1'=>25,'m2'=>10]));
$ll = array_map(fn ($d) => point($d + 20) + ['x'=>$d],[12,16,20,24,28]);
$data = [
    'll'=>$ll,'pl'=>[point(21),point(23)],'natural'=>28,'clay'=>25,
    'shrinkage'=>['mw'=>50,'md'=>35,'vw'=>30,'vd'=>20.6,'rho'=>1],
];
$result = $calculator->calculate('cone80',$data);
foreach (['LL'=>40,'PL'=>22,'PI'=>18,'LI'=>1/3,'CI'=>2/3,'A'=>.72,'SL'=>16,'r2'=>1,'pl_difference'=>2] as $key=>$expected) {
    near($expected,$result[$key]);
}
same('CL',$result['zone']);
same([], $result['warnings']);
foreach ([[40,18,'CL'],[60,35,'CH'],[40,10,'ML'],[60,20,'MH'],[50,10,'MH'],[28,6,'CL-ML']] as [$liquid,$index,$zone]) {
    $points = array_map(fn ($d) => point($liquid + $d - 20) + ['x'=>$d],[12,16,20,24,28]);
    same($zone,$calculator->calculate('cone80',['ll'=>$points,'pl'=>[point($liquid-$index),point($liquid-$index)]])['zone']);
}
$result = $calculator->calculate('cone80', ['ll'=>$ll,'pl'=>[point(40),point(40)]]);
near(0,$result['PI']);
same(null,$result['LI']);
same(null,$result['CI']);
$result = $calculator->calculate('cone80', ['ll'=>$ll,'pl_status'=>'np']);
same('np',$result['pl_status']);
same(null,$result['PI']);
error('E004',fn () => $calculator->calculate('cone80',['ll'=>array_slice($ll,0,2)]));
error('E005',fn () => $calculator->calculate('cone80',['ll'=>$ll,'pl'=>[point(45),point(45)]]));
$casagrande = array_map(fn ($n) => point(40 - 25 * log10($n/25)) + ['x'=>$n],[15,20,25,30,35]);
$result = $calculator->calculate('casagrande',['ll'=>$casagrande]);
near(40,$result['LL']);
near(25,$result['FI']);
$one = array_map(fn ($n) => point(40 / ($n/25)**.121) + ['x'=>$n],[22,26]);
near(40,$calculator->calculate('casagrande-one',['ll'=>$one])['LL']);
$cone60 = array_map(fn ($d) => point(40 + 25 * log10($d/10)) + ['x'=>$d],[5,7,10,12,15]);
near(40,$calculator->calculate('cone60',['ll'=>$cone60])['LL']);
$result = $calculator->calculate('cone80',$data + ['sieve10'=>80,'sieve40'=>72,'sieve200'=>60]);
same('A-6',$result['aashto']['group']);
same(9,$result['aashto']['gi']);
$np = $calculator->calculate('cone80',['pl_status'=>'np','sieve10'=>90,'sieve40'=>75,'sieve200'=>8]);
same(null,$np['PI']);
same('A-3',$np['aashto']['group']);
echo "$assertions assertions passed.\n";
