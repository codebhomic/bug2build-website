<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:8081/bug2build_website/");

$site_settings = [
    "MenuBar" => [
        "index.html",
        "about_us.html",
        "contributors.html",
    ],
];

echo json_encode($site_settings);
?>