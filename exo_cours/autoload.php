<?php

spl_autoload_register(function (string $className){
    $className = str_replace("\\","/",$className);
    require_once $className . ".php";
});