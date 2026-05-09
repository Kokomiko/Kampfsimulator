<?php
class BattleEngine
{
    protected $units;
    protected $generals;
    public function __construct(array $units, array $generals)
    {
        $this->units = $units;
        $this->generals = $generals;
    }

    public function simulateOneWave(array $attackerTroops, array $defenderTroops, string $attackerGeneral, array $options = [])
    {
        $maxRounds = $options['max_rounds'] ?? 50;
        $atkGroups = $this->initGroups($attackerTroops);
        $defGroups = $this->initGroups($defenderTroops);
        $atkGroups = $this->applyGeneralBonuses($atkGroups, $attackerGeneral);

        $round = 0;
        $log = [];
        while ($round < $maxRounds && $this->groupsAlive($atkGroups) && $this->groupsAlive($defGroups)) {
            $round++;
            $atkOut = $this->calculateOutgoing($atkGroups, $defGroups);
            $defOut = $this->calculateOutgoing($defGroups, $atkGroups);
            $this->applyDamage($defGroups, $atkOut);
            $this->applyDamage($atkGroups, $defOut);
            $log[] = $this->snapshot($round, $atkGroups, $defGroups);
        }

        return [
            'rounds' => $round,
            'attacker' => $this->groupsSummary($atkGroups),
            'defender' => $this->groupsSummary($defGroups),
            'log' => $log,
            'winner' => $this->determineWinner($atkGroups, $defGroups),
        ];
    }

    protected function initGroups(array $troops)
    {
        $groups = [];
        foreach ($troops as $name => $count) {
            if ($count <= 0) continue;
            if (!isset($this->units[$name])) {
                throw new Exception("Unknown unit: $name");
            }
            $spec = $this->units[$name];
            $groups[$name] = [
                'name' => $name,
                'count' => (float)$count,
                'hp' => (float)$spec['hp'],
                'atk' => (float)$spec['atk'],
                'def' => (float)$spec['def'],
                'type' => $spec['type'],
                'hp_total' => (float)$count * $spec['hp'],
            ];
        }
        return $groups;
    }

    protected function applyGeneralBonuses(array $groups, string $generalKey)
    {
        if (!isset($this->generals[$generalKey])) return $groups;
        $g = $this->generals[$generalKey];
        if (empty($g['bonuses'])) return $groups;

        foreach ($groups as &$grp) {
            foreach ($g['bonuses'] as $k => $v) {
                if (($k === 'all') || ($grp['type'] === $k) || ($grp['name'] === $k)) {
                    if (isset($v['atk_mul'])) $grp['atk'] *= $v['atk_mul'];
                    if (isset($v['def_mul'])) $grp['def'] *= $v['def_mul'];
                    if (isset($v['hp_mul'])) $grp['hp'] *= $v['hp_mul'];
                }
            }
            $grp['hp_total'] = $grp['count'] * $grp['hp'];
        }
        unset($grp);
        return $groups;
    }

    protected function calculateOutgoing(array $sourceGroups, array $targetGroups)
    {
        $totalEnemyHP = 0;
        foreach ($targetGroups as $g) {
            $totalEnemyHP += $g['hp_total'];
        }

        $damages = [];
        foreach ($sourceGroups as $s) {
            if ($s['hp_total'] <= 0) {
                $damages[$s['name']] = 0;
                continue;
            }
            $unitsAlive = max(1, floor($s['hp_total'] / $s['hp']));
            $dmgPerHit = max(1, $s['atk'] - $this->estimateDefForTarget($targetGroups, $s));
            $damageProduced = $unitsAlive * $dmgPerHit;
            $damages[$s['name']] = $damageProduced;
        }

        $outgoing = [];
        foreach ($targetGroups as $tname => $t) {
            $outgoing[$tname] = 0.0;
        }
        foreach ($sourceGroups as $s) {
            $prod = $damages[$s['name']];
            if ($prod <= 0 || $totalEnemyHP <= 0) continue;
            foreach ($targetGroups as $tname => $t) {
                $share = $t['hp_total'] / $totalEnemyHP;
                $outgoing[$tname] += $prod * $share;
            }
        }
        return $outgoing;
    }

    protected function estimateDefForTarget(array $targetGroups, array $sourceGroup)
    {
        $sum = 0; $count = 0;
        foreach ($targetGroups as $t) {
            if ($t['hp_total'] > 0) { $sum += $t['def']; $count++; }
        }
        return $count ? ($sum / $count) : 0;
    }

    protected function applyDamage(array &$groups, array $damageMap)
    {
        foreach ($damageMap as $tname => $dmg) {
            if (!isset($groups[$tname])) continue;
            $groups[$tname]['hp_total'] -= $dmg;
            if ($groups[$tname]['hp_total'] < 0) $groups[$tname]['hp_total'] = 0;
            $groups[$tname]['count'] = $groups[$tname]['hp_total'] > 0 ? $groups[$tname]['hp_total'] / $groups[$tname]['hp'] : 0;
        }
    }

    protected function groupsAlive(array $groups)
    {
        foreach ($groups as $g) {
            if ($g['hp_total'] > 0) return true;
        }
        return false;
    }

    protected function snapshot($round, $atkGroups, $defGroups)
    {
        return [
            'round' => $round,
            'attacker' => $this->groupsSummary($atkGroups),
            'defender' => $this->groupsSummary($defGroups),
        ];
    }

    protected function groupsSummary(array $groups)
    {
        $out = [];
        foreach ($groups as $g) {
            $out[$g['name']] = [
                'count' => round($g['count'],2),
                'hp_total' => round($g['hp_total'],2),
            ];
        }
        return $out;
    }

    protected function determineWinner($atkGroups, $defGroups)
    {
        $atkHP = 0; $defHP = 0;
        foreach ($atkGroups as $g) $atkHP += $g['hp_total'];
        foreach ($defGroups as $g) $defHP += $g['hp_total'];
        if ($atkHP > 0 && $defHP == 0) return 'attacker';
        if ($defHP > 0 && $atkHP == 0) return 'defender';
        if ($atkHP == 0 && $defHP == 0) return 'draw';
        return ($atkHP > $defHP) ? 'attacker' : 'defender';
    }
}