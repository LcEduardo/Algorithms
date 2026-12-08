<?php

function searchMinor($arr) {
    $les = $arr[0];
    $less_index = 0;

    foreach($arr as $i => $value) {
        if ($value < $les) {
            $less = $value;
            $less_index = $i;
        }
    }
    return $less_index;
}

$list = [9, 4, 5, 3, 2];
var_dump(searchMinor($list));