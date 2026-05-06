<?php
function srednia($liczby) {
    return array_sum($liczby) / count($liczby);
}
function srednia_wazona($liczby, $wagi) {
    return array_sum(array_map(fn($l,$w) => $l*$w, $liczby, $wagi)) / array_sum($wagi);
}