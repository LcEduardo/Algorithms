<?php

// find the biggest value in a list

function biggest($list) {
    echo "chamada\n";
    $first = array_shift($list);

    if (count($list) < 1) {
        return $first;
    }

    $biggestOfRest = biggest($list);

    if ($first > $biggestOfRest) {
        return $first;
    }

    return $biggestOfRest;
}

echo biggest([1, 2, 3, 4, 5]);