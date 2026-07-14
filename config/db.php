<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventory_system";

$conn = mysql_connect($host, $user, $pass);

if (!$conn) {
    die("MySQL 연결 실패 : " . mysql_error());
}

mysql_select_db($db, $conn);

mysql_query("SET NAMES utf8");
?>