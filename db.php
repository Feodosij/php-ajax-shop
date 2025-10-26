<?php
// db.php

$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'root';
$db_name = 'enima_test';

$connect_db = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($connect_db->connect_error) {
    die("fail connect to db: " . $connect_db->connect_error);
}

$connect_db->set_charset("utf8mb4");

session_start();