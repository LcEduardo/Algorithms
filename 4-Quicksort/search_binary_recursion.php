<?php

function searchBinary($list, $target, $high,  $low = 0) {

    if ($low > $high) {
        return null;
    }

    $mid = (int) floor(($low + $high) / 2);

    if ($list[$mid] === $target) {
        return $mid;
    }

    if ($list[$mid] > $target) {
        $high = $mid - 1;
        $element = searchBinary($list, $target, $high, $low);

        return $element;
    }else {
        $low = $mid + 1;
        $element = searchBinary($list, $target, $high, $low);

        return $element;
    }
}

$list = [1,2,3,4,5,6,7,8,9, 10, 11, 12];
$high = count($list) - 1;
$find = searchBinary($list, 13, $high);

if ($find !== null) {
    echo "Find in " . $find . "\n";
} else{ 
    echo "Don't find\n";
}