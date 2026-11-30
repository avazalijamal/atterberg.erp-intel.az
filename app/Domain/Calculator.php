<?php
namespace App\Domain;

use DomainException;

final class Calculator
{
    public const METHODS = ['casagrande', 'casagrande-one', 'cone80', 'cone60'];

    public function __construct(private readonly RoadClassification $road = new RoadClassification) {}

    public function calculate(string $method, array $data): array
    {
        $warnings = [];
        $result = ['algorithm' => '1.0.0', 'profile' => 'internal-draft-v1', 'units' => ['limits' => '%', 'depth' => 'mm', 'mass' => 'g'], 'warnings' => []];
        $points = [];
        foreach ($data['ll'] ?? [] as $point) {
            $water = $this->moisture($point);
            if (!empty($point['excluded'])) {
                continue;
            }
            $x = (float) $point['x'];
            if ($x <= 0 || (str_starts_with($method, 'casagrande') && floor($x) !== $x)) {
                throw new DomainException('E014: Zərbə sayı və ya batma dərinliyi etibarsızdır.');
            }
            $points[] = ['x' => $x, 'water' => $water];
        }
        $result['points'] = $points;
        $result['LL'] = null;
        $result['FI'] = null;
        if ($points !== []) {
            $minimum = $method === 'casagrande-one' ? 2 : ($method === 'casagrande' ? 3 : 4);
            if (count($points) < $minimum) {
                throw new DomainException('E004: Minimum nöqtə sayı: '.$minimum);
            }
            if ($method === 'casagrande-one') {
                $corrected = array_map(fn ($p) => $p['water'] * ($p['x'] / 25) ** .121, $points);
                $result['LL'] = array_sum($corrected) / count($corrected);
                $warnings[] = 'E008: Birnöqtəli metodun normativ tətbiq şərtlərini yoxlayın.';
            } else {
                $reference = match ($method) { 'casagrande' => 25, 'cone80' => 20, 'cone60' => 10 };
                $result += $this->fit($points, $reference, $method !== 'cone80');
                $result['LL'] = $result['prediction'];
                if ($result['r2'] === null || $result['r2'] < .95) $warnings[] = 'E007: R² daxili QA həddindən aşağıdır və ya təyin olunmur.';
                if ($reference < min(array_column($points,'x')) || $reference > max(array_column($points,'x'))) $warnings[] = 'E008: İstinad nöqtəsi ölçmə diapazonundan kənardadır.';
                if ($method === 'casagrande' ? $result['slope'] >= 0 : $result['slope'] <= 0) $warnings[] = 'E016: Reqressiya meyli yoxlanmalıdır.';
                if ($method === 'casagrande' && $result['slope'] < 0) $result['FI'] = -$result['slope'];
                if ($result['LL'] < 0) throw new DomainException('E016: Hesablanmış LL mənfidir.');
            }
        } elseif (!empty($data['ll'])) {
            throw new DomainException('E004: Aktiv LL ölçmə nöqtəsi qalmayıb.');
        }

        $plStatus = $data['pl_status'] ?? 'measured';
        $plastic = array_map($this->moisture(...), $data['pl'] ?? []);
        if ($plStatus === 'measured' && count($plastic) === 1) throw new DomainException('E014: PL üçün ən azı iki təkrar daxil edin.');
        $pl = $plStatus === 'measured' && count($plastic) >= 2 ? array_sum($plastic) / count($plastic) : null;
        $result['PL'] = $pl;
        $result['pl_status'] = $plStatus === 'measured' && $pl === null ? 'not_tested' : $plStatus;
        $result['pl_points'] = $plastic;
        $result['pl_difference'] = $pl !== null ? max($plastic) - min($plastic) : null;
        if ($result['pl_difference'] > 2 + 1e-9) $warnings[] = 'E011: PL təkrarlarının fərqi 2 faiz bəndindən çoxdur (daxili hədd).';

        $ll = $result['LL'];
        if ($ll !== null && $pl !== null && $pl > $ll) throw new DomainException('E005: PL, LL-dən böyükdür. Ölçmələri yoxlayın.');
        $pi = $ll !== null && $pl !== null ? $ll - $pl : null;
        $water = isset($data['natural']) ? (float) $data['natural'] : (isset($data['natural_masses']) ? $this->moisture($data['natural_masses']) : null);
        $clay = (float) ($data['clay'] ?? 0);
        $result += [
            'PI' => $pi, 'natural' => $water,
            'LI' => $pi > 0 && $water !== null ? ($water - $pl) / $pi : null,
            'CI' => $pi > 0 && $water !== null ? ($ll - $water) / $pi : null,
            'TI' => $pi !== null && $result['FI'] > 0 ? $pi / $result['FI'] : null,
            'A' => $pi !== null && $clay > 0 ? $pi / $clay : null,
        ];
        if ($pi === 0.0) $warnings[] = 'E006: PI = 0. LI və CI təyin olunmur.';
        $result['activity'] = $result['A'] === null ? null : ($result['A'] < .75 ? 'low' : ($result['A'] <= 1.25 ? 'normal' : 'high'));
        $result['SL'] = null;
        if (isset($data['shrinkage'])) {
            $s = $data['shrinkage'];
            [$mw,$md,$vw,$vd,$rho] = array_map(fn ($key) => (float) $s[$key], ['mw','md','vw','vd','rho']);
            if ($mw < $md || $vw < $vd || min($md,$vd,$rho) <= 0) throw new DomainException('E017: Kütlə, həcm və ya sıxlığı yoxlayın.');
            $sl = 100 * (($mw - $md) - ($vw - $vd) * $rho) / $md;
            $result['SL'] = $sl;
            $result['SR'] = $md / ($vd * $rho);
            $result['VS'] = 100 * ($vw - $vd) / $vd;
            if ($sl < 0 || ($pl !== null && $sl > $pl)) $warnings[] = 'E018: SL ölçmələrini yoxlayın.';
        }
        $result['zone'] = null;
        $result['aashto'] = null;
        if ($pi !== null) {
            $above = $pi >= max(4, .73 * ($ll - 20));
            $result['zone'] = $ll >= 50 ? ($above ? 'CH' : 'MH') : ($above ? ($pi <= 7 ? 'CL-ML' : 'CL') : 'ML');
            if ($pi > .9 * ($ll - 8)) $warnings[] = 'E010: Nöqtə U xəttindən yuxarıdır.';
        }
        if (isset($data['sieve10'], $data['sieve40'], $data['sieve200']) && ($pi !== null || $plStatus === 'np')) {
            $result['aashto'] = $this->road->classify($ll, $pi, (float)$data['sieve10'], (float)$data['sieve40'], (float)$data['sieve200'], $plStatus === 'np');
        }
        $result['warnings'] = $warnings;
        return $result;
    }

    public function moisture(array $point): float
    {
        [$m0,$m1,$m2] = array_map(fn ($key) => (float) $point[$key], ['m0','m1','m2']);
        if (!is_finite($m0) || !is_finite($m1) || !is_finite($m2)) throw new DomainException('E014: Kütlə sonlu rəqəm olmalıdır.');
        if ($m0 < 0 || $m1 < 0 || $m2 < 0) throw new DomainException('E001: Kütlə mənfi ola bilməz.');
        if ($m1 < $m2) throw new DomainException('E002: Nəm kütlə quru kütlədən azdır.');
        if ($m2 <= $m0) throw new DomainException('E003: Quru kütlə boş qabın kütləsindən böyük olmalıdır.');
        $water = 100 * ($m1 - $m2) / ($m2 - $m0);
        if (!is_finite($water)) throw new DomainException('E017: Nəmlik hesablama diapazonundan kənardadır.');
        return $water;
    }

    private function fit(array $points, float $reference, bool $log): array
    {
        $transform = fn ($x) => $log ? log10($x) : $x;
        $x = array_map($transform, array_column($points, 'x'));
        $y = array_column($points, 'water');
        $n = count($points);
        $meanX = array_sum($x) / $n;
        $meanY = array_sum($y) / $n;
        $xx = $xy = $yy = 0.0;
        foreach ($x as $i => $value) {
            $dx = $value - $meanX;
            $dy = $y[$i] - $meanY;
            $xx += $dx ** 2;
            $xy += $dx * $dy;
            $yy += $dy ** 2;
        }
        if ($xx <= 0) throw new DomainException('E017: Reqressiya üçün fərqli X qiymətləri tələb olunur.');
        $slope = $xy / $xx;
        $intercept = $meanY - $slope * $meanX;
        $r2 = $yy > 0 ? min(1, $xy ** 2 / ($xx * $yy)) : null;
        return ['slope' => $slope, 'intercept' => $intercept, 'r2' => $r2, 'reference' => $reference,
            'logarithmic' => $log, 'prediction' => $slope * $transform($reference) + $intercept];
    }
}
