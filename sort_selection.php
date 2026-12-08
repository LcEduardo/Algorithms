<?php

function searchMinor($arr) {
    $les = $arr[0];
    $less_index = 0;

    foreach($arr as $i => $value) {
        if ($value < $les) {
            $les = $value;
            $less_index = $i;
        }
    }
    return $less_index;
}

function selectionSort($arr) {
    $newArr = [];
    $length = count($arr);

    for ($i = 0; $i < $length; $i++) {
        $less = searchMinor($arr);
        $newArr[] = $arr[$less];
        unset($arr[$less]);
        $arr = array_values($arr);
    }

    return $newArr;
}
$list = [9, 4, 5, 3, 2];
$arr = selectionSort($list);
echo json_encode($arr);