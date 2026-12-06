<?php
/**
 * Snapshot stub — production credentials только на хостинге.
 * Локальный превью: подключите MySQL или заглушку reviews (data/reviews-export.json).
 */
function connectDB()
{
    $host = getenv('LIREATE_COM_DB_HOST') ? getenv('LIREATE_COM_DB_HOST') : 'localhost';
    $user = getenv('LIREATE_COM_DB_USER') ? getenv('LIREATE_COM_DB_USER') : '';
    $pass = getenv('LIREATE_COM_DB_PASS') ? getenv('LIREATE_COM_DB_PASS') : '';
    $name = getenv('LIREATE_COM_DB_NAME') ? getenv('LIREATE_COM_DB_NAME') : '';
  if ($user === '' || $name === '') {
        return null;
    }
    $connect = @new mysqli($host, $user, $pass, $name);
  if ($connect && mysqli_connect_errno()) {
        return null;
    }
  if ($connect) {
        mysqli_set_charset($connect, 'UTF8');
    }
    return $connect;
}

function selectRow($table, $name)
{
    $connect = connectDB();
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