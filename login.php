<?php
session_start();
include "config/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = mysql_real_escape_string($_POST['username']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users
            WHERE username='$username'
            AND password='$password'
            LIMIT 1";

    $result = mysql_query($sql);

    if(mysql_num_rows($result)==1){

        $user = mysql_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;

    }else{

        $error = "아이디 또는 비밀번호가 틀렸습니다.";

    }

}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>로그인</title>
</head>

<body>

<h2>재고관리 시스템</h2>

<form method="post">

아이디<br>
<input type="text" name="username"><br><br>

비밀번호<br>
<input type="password" name="password"><br><br>

<input type="submit" value="로그인">

</form>

<div style="color:red;">
<?php echo $error; ?>
</div>

</body>
</html>