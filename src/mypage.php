<?php
    require_once 'common.php';
    include_once 'login_check.php';
    
    $user = $_SESSION['user'];
?>

<html>
    <h1>마이페이지</h1>
    <p>아이디: <?php echo $user['user_id']; ?></p>
    <p>이름: <?php echo $user['user_name']; ?></p>
    <p>이메일: <?php echo $user['user_email']; ?></p>
    <a href="main.php">메인으로</a>
</html>