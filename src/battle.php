<?php
$data = include __DIR__ . '/data/sample_data.php';
require __DIR__ . '/src/BattleEngine.php';

$units = $data['units'];
$generals = $data['generals'];
$islands = $data['islands'];

$opts = getopt("", ["island:","camp:","general:","troops:","top::"]);
if (!isset($opts['island']) || !isset($opts['camp']) || !isset($opts['general']) || !isset($opts['troops'])) {
    echo "Usage: php battle.php --island=ID --camp=ID --general=GeneralKey --troops=\"UnitA:count,UnitB:count\"\n";
    exit(1);
}

$islandId = (int)$opts['island'];
$campId = (int)$opts['camp'];
$generalKey = $opts['general'];
$troopsArg = $opts['troops'];

if (!isset($islands[$islandId])) { echo "Unknown island\n"; exit(1); }
if (!isset($islands[$islandId]['camps'][$campId])) { echo "Unknown camp\n"; exit(1); }
if (!isset($generals[$generalKey])) { echo "Unknown general\n"; exit(1); }

$attackerTroops = [];
$parts = array_filter(array_map('trim', explode(',', $troopsArg)));
foreach ($parts as $p) {
    if (strpos($p, ':') === false) continue;
    list($u,$c) = array_map('trim', explode(':', $p, 2));
    $c = (int)$c;
    if ($c <= 0) continue;
    if (!isset($units[$u])) { echo "Unknown unit: $u\n"; exit(1); }
    $attackerTroops[$u] = $c;
}

$defenderTroops = $islands[$islandId]['camps'][$campId]['units'];

$engine = new BattleEngine($units, $generals);
$result = $engine->simulateOneWave($attackerTroops, $defenderTroops, $generalKey);

echo "Battle: Island {$islands[$islandId]['name']} - Camp {$islands[$islandId]['camps'][$campId]['name']}\n";
echo "General: $generalKey\n";
echo "Rounds: {$result['rounds']}\n";
echo "Winner: {$result['winner']}\n";
echo "Attacker summary:\n";
foreach ($result['attacker'] as $name => $s) {
    echo "  $name => count={$s['count']}, hp_total={$s['hp_total']}\n";
}
echo "Defender summary:\n";
foreach ($result['defender'] as $name => $s) {
    echo "  $name => count={$s['count']}, hp_total={$s['hp_total']}\n";
}
