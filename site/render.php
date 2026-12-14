<?php
    $pages = [
        'site/index' => '/var/www/html/site/index.php',
        'site/404' => '/var/www/html/site/404.php',
        'site/about' => '/var/www/html/site/about.php'
    ];

    $page = $_GET['page'] ?? 'site/index';

    if (is_string($page) && isset($pages[$page])) {
        include $pages[$page];
    }

    else {
        include $pages['site/index'];
    }
?>