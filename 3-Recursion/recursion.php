<?php

$mainBox = [
    [["sock", ["photo"]], 
    [ ["pen"], ["coin", "key"],], 
    "book",]
];

function searchForKey($mainBox) {
    foreach($mainBox as $item) {
        if (is_array($item)){
            if (searchForKey($item)) {
                return true;
            }
        } elseif($item == "key") {
            return true;
        }
    }

    return false;
}

if(searchForKey($mainBox)) {
    echo "Achei a chave";
} else {
    echo "não achei a chave";
}
 