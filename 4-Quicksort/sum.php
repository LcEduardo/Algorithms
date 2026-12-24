<?php

$list = [2, 4, 6, 1];

function sum1($list) {
    
    if(empty($list)) {
        return 0;
    }
    $num = array_shift($list);
    return $num + sum1($list);

}

echo sum1($list);