<?php
 
$uitslagen = [
    ['thuis' => 'Feyenoord', 'uit' => 'FC Twente', 'uitslag' => [1, 2]],
    ['thuis' => 'AZ', 'uit' => 'RKC Waalwijk', 'uitslag' => [1, 3]],
    ['thuis' => 'PEC Zwolle', 'uit' => 'PSV', 'uitslag' => [1, 2]],
    ['thuis' => 'Heracles Almelo', 'uit' => 'Sparta Rotterdam', 'uitslag' => [1, 3]],
    ['thuis' => 'sc Heerenveen', 'uit' => 'Go Ahead Eagles', 'uitslag' => [3, 1]],
    ['thuis' => 'FC Groningen', 'uit' => 'SC Cambuur', 'uitslag' => [2, 3]],
    ['thuis' => 'Vitesse', 'uit' => 'Ajax', 'uitslag' => [2, 2]],
    ['thuis' => 'Willem I', 'uit' => 'FC Utrecht', 'uitslag' => [3, 0]],
    ['thuis' => 'N.E.C.', 'uit' => 'Fortuna Sittard', 'uitslag' => [0, 1]],
   
];
 
 
echo "<html><head><title>Voetbal Uitslagen</title>";
echo "<style>
    table { border-collapse: collapse; width: 80%; margin: 20px auto; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
    th { background-color: #f4f4f4; }
</style></head><body>";
 
echo "<h1 style='text-align: center;'>Voetbaluitslagen</h1>";
echo "<table><tr><th>Thuis</th><th>Uit</th><th>Thuis Score</th><th>Uit Score</th></tr>";
foreach ($uitslagen as $uitslag) {
    echo "<tr>";
    echo "<td>{$uitslag['thuis']}</td>";
    echo "<td>{$uitslag['uit']}</td>";
    echo "<td>{$uitslag['uitslag'][0]}</td>";
    echo "<td>{$uitslag['uitslag'][1]}</td>";
    echo "</tr>";
}
echo "</table>";
 
$punten = [];
$gespeeld = [];
foreach ($uitslagen as $uitslag) {
    $punten[$uitslag['thuis']] = 0;
    $punten[$uitslag['uit']] = 0;
    $gespeeld[$uitslag['thuis']] = 0;
    $gespeeld[$uitslag['uit']] = 0;
}
 
foreach ($uitslagen as $uitslag) {
    $thuis = $uitslag['thuis'];
    $uit = $uitslag['uit'];
    $thuisScore = $uitslag['uitslag'][0];
    $uitScore = $uitslag['uitslag'][1];
 
    $gespeeld[$thuis]++;
    $gespeeld[$uit]++;
 
    if ($thuisScore > $uitScore) {
        $punten[$thuis] += 3;
    } elseif ($thuisScore < $uitScore) {
        $punten[$uit] += 3;
    } else {
        $punten[$thuis] += 1;
        $punten[$uit] += 1;
    }
}
 
arsort($punten);
echo "<h1 style='text-align: center;'>Clubstatistieken</h1>";
echo "<table><tr><th>Club</th><th>Punten</th><th>Gespeeld</th></tr>";
foreach ($punten as $club => $punt) {
    echo "<tr>";
    echo "<td>$club</td>";
    echo "<td>$punt</td>";
    echo "<td>{$gespeeld[$club]}</td>";
    echo "</tr>";
}
echo "</table>";
echo "</body></html>";
?>