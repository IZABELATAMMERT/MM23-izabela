<?php

function dump(...$args) {
    echo "<prev>";
    var_dump(...$args);
    echo "</prev>";
}

function view($viewName, $variables=[]) {
    extract($variables);
     include __DIR__ . "/../$viewNmae.php";
}