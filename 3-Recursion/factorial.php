<?php

function fat($x) {
    var_dump($x);
    if ($x == 1) {
        return 1;
    }else {
        return $x * fat($x - 1);
    }
}

echo fat(6);