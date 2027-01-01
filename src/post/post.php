<?php
    include_once '../login_check.php';
?>

<!DOCTYPE html>
<html>
    <body>
        <form action="post_proc.php" method="POST">
            <input type="text" name="post_title" placeholder="제목을 입력하세요."><br>
            <textarea name="post_content" placeholder="내용을 입력하세요."></textarea><br>
            <input type="submit" value="글쓰기">
        </form>
    </body>
</html>