<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>메인</title>
</head>

<body>

<h2>로그인 성공</h2>

환영합니다.
<b><?php echo $_SESSION['name']; ?></b> 님

<br><br>

권한 :
<?php echo $_SESSION['role']; ?>

<br><br>

<a href="logout.php">로그아웃</a>

</body>
</html>