<?php

function get_services()
{
    $file = __DIR__ . "/data/Services.json";

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);

    $Services = json_decode($content, true);

    return $Services;
}

$Services = get_services();

require('index-html.php');

?>