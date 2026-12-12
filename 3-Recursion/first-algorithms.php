<?php

$mainBox = [
    [["sock", ["photo"]], 
    [ ["pen"], ["coin", "key"],], 
    "book",]
];

function searchForKey($mainBox) {
    $stack = $mainBox;
    while(!empty($stack)) {
        $box = array_shift($stack);
        var_dump($box);
        foreach($box as $item) {
            if(is_array($item)) {
                $stack[] = $item;
            } else if ($item == "key") {
                return "I find the key";
            }
        }
    }

    return "I don't find the key";
}

echo searchForKey($mainBox);