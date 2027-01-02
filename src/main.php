<?php
    require_once 'common.php';
    include_once 'login_check.php';
?>

<html>
    <?php echo $_SESSION['user']['user_name']. '님 환영합니다.<br>'; ?>
    <a href="mypage.php">my page</a>
    <br>
    <a href="logout.php">logout</a>
    <br>
    <!-- <a href="post/list.php">글목록</a> -->
    <hr>
    <?php require_once 'post/list.php'; ?>
</html>