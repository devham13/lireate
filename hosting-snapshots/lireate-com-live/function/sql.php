<?php
require_once __DIR__ . '/lireate-http-guard.php';
lireateDenyUnlessIncluded(__FILE__);

/**
 * Snapshot stub — production credentials только на хостинге.
 * Превью: MySQL через env или заглушка отзывов (hosting-snapshots/lireate-com/data/reviews-export.json).
 */

function connectDBOptional()
{
    $host = getenv('LIREATE_COM_DB_HOST') ? getenv('LIREATE_COM_DB_HOST') : 'localhost';
    $user = getenv('LIREATE_COM_DB_USER') ? getenv('LIREATE_COM_DB_USER') : '';
    $pass = getenv('LIREATE_COM_DB_PASS') ? getenv('LIREATE_COM_DB_PASS') : '';
    $name = getenv('LIREATE_COM_DB_NAME') ? getenv('LIREATE_COM_DB_NAME') : '';
    if ($user === '' || $name === '') {
        return null;
    }
    mysqli_report(MYSQLI_REPORT_OFF);
    $connect = @new mysqli($host, $user, $pass, $name);
    if ($connect->connect_error) {
        return null;
    }
    if (!$connect->set_charset('utf8mb4')) {
        return null;
    }
    return $connect;
}

function connectDB()
{
    $c = connectDBOptional();
    if (!$c) {
        die('Database connection error. Please try again later.');
    }
    return $c;
}

function selectRow($table, $name)
{
    $connect = connectDBOptional();
    if (!$connect) {
        return null;
    }
    $select = "SELECT * FROM $table WHERE url = '$name'";
    $result = $connect->query($select);
    if (!$result) {
        return null;
    }
    return $result->fetch_assoc();
}