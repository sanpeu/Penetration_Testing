<?php
    session_start();
    require_once "init.php";
    
    const INIT_FILE = "/tmp/init.lock";
    check_init(INIT_FILE);

    if ($_SESSION['user']) {
        header('Location: main.php');
        exit;
    }
?>

<html>
    <h1>로그인</h1>
        <form action="login_proc.php" method="POST">
        아이디 : <input type="text" name="id" /><br />
        비밀번호 : <input type="password" name="pw" /><br />
        <input type="submit" value="로그인" />
        </form>
    <a href="join.html">회원가입</a>
</html>
