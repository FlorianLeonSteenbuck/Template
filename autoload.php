<?php
require_once __DIR__ . "/../Wall/autoload.php";
require_once __DIR__ . "/../Web/autoload.php";
require_once __DIR__ . "/../Http/autoload.php";
require_once __DIR__ . "/../Microwave/autoload.php";
require_once __DIR__ . "/../Local/autoload.php";

spl_autoload_register(function(string $class) {
    $names = explode("\\", $class, 2);
    if (count($names) !== 2 || $names[0] !== "Template") {
        return;
    }
    $class = $names[1];
    unset($names);
    require_once __DIR__ . "/" . $class . ".php";
});
