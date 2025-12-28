<?php
    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    switch ($url) {
        case '/':
            require 'home.php';
            break;
        default:
            http_response_code(404);
            require '404.php';
            break;
    }