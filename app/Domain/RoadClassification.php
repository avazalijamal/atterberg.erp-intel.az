<?php
namespace App\Domain;

use DomainException;

final class RoadClassification
{
    public function classify(?float $ll, ?float $pi, float $p10, float $p40, float $fines, bool $np = false): ?array
    {
        if ($p10 < $p40 || $p40 < $fines) throw new DomainException('E015: Ələk keçidləri azalan qaydada olmalıdır.');
        $group = match (true) {
            $p10 <= 50 && $p40 <= 30 && $fines <= 15 && ($np || ($pi !== null && $pi <= 6)) => 'A-1-a',
            $p40 <= 50 && $fines <= 25 && ($np || ($pi !== null && $pi <= 6)) => 'A-1-b',
            $p40 > 50 && $fines <= 10 && $np => 'A-3',
            $ll === null || $pi === null => null,
            $fines <= 35 && $ll <= 40 && $pi <= 10 => 'A-2-4',
            $fines <= 35 && $pi <= 10 => 'A-2-5',
            $fines <= 35 && $ll <= 40 => 'A-2-6',
            $fines <= 35 => 'A-2-7',
            $ll <= 40 && $pi <= 10 => 'A-4',
            $pi <= 10 => 'A-5',
            $ll <= 40 => 'A-6',
            $pi <= $ll - 30 => 'A-7-5',
            default => 'A-7-6',
        };
        if ($group === null) return null;
        $plasticity = .01 * max(0, $fines - 15) * max(0, $pi - 10);
        $liquid = max(0, $fines - 35) * (.2 + .005 * max(0, $ll - 40));
        $gi = match ($group) {
            'A-1-a', 'A-1-b', 'A-3', 'A-2-4', 'A-2-5' => 0,
            'A-2-6', 'A-2-7' => (int) round($plasticity),
            default => (int) round($plasticity + $liquid),
        };
        return ['group' => $group, 'gi' => $gi, 'status' => 'preliminary'];
    }
}
