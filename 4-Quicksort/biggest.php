<?php

// find the biggest value in a list

$list = [1, 5];

function biggest($list) {

    if (count($list) == 1) {
        return $first;
    }

    $first = array_shift($list);

    if ($first > biggest($list)) {
        return $first;
    }

    return biggest($list);
}

echo biggest($list);