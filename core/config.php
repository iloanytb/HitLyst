<?php

define('ROOT_PATH', __DIR__ . '/../');

if($_SERVER['SERVER_NAME']=='localhost'){
    define('ROOT','http://localhost/MVCAgence');
    define('DB_HOST','localhost');
    define('DB_NAME','bdmvcagence');
    define('DB_USER','root');
    define('DB_PASSWORD','');
} else {
    define('ROOT','http://www.SiteImmo.com');
    define('DB_HOST','localhost');
    define('DB_NAME','bdmvcagence');
    define('DB_USER','root');
    define('DB_PASSWORD','');
}

define ('BASE_URL', ROOT);