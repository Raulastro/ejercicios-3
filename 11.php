<?php

$gmail = "raul@gmail.com";

if (strpos($gmail, "@") != false) {
    echo strpos($gmail, "@");
} else {
    echo "no tiene @";
}

?>