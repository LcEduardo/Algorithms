<?php

$list = [1, 2, 3, 4, 5, 6 , 7 ,8];

function counter($list) {
    if (empty($list)) {
        return 0;
    }

    array_shift($list);
    return 1 + counter($list);
}

echo counter($list);