<?php

$list = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$target = 10;

$low = 0;
$high = count($list) - 1;
$count = 0;

while ($low <= $high) {
    $count++;
    $half = (int) round(($low + $high) / 2);
    $kick = $list[$half];

    echo $count . "\n";
    if ($kick === $target) {
        echo "-> " . $half . "\n";
        return 0;
    }

    if ($kick > $target) {
        $high = $half - 1;
    }else {
        $low = $half + 1;
    }
}

echo "null";
return 0;
