<?php

require_once 'config.php';

$conn_string = "host=" . DB_HOST . " port=" . DB_PORT . " dbname=" . DB_NAME . " user=" . DB_USER . " password=" . DB_PASS;

$dbconn = pg_connect($conn_string);

if(!$dbconn) {
    die("Database connection failed: " . pg_last_error());
}

?>