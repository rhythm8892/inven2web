<?php
header("Content-Type: text/html; charset=utf-8");

include "config/db.php";

echo "<h2>DB 연결 성공!</h2>";

$sql = "SELECT * FROM users";

$result = mysql_query($sql);

if (!$result) {
    die("SQL 오류 : " . mysql_error());
}

while($row = mysql_fetch_assoc($result))
{
    echo $row['username']."<br>";
}
?>