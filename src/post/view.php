<?php
    require_once "../common.php";

    $post_id = $_GET['no']; // 이거 숫자인지 검사
    $conn = get_conn();
    $sql = "SELECT * FROM posts WHERE id={$post_id};";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
?>

<html>
    <a href="/main.php">글목록</a>
    <br>
    <?php echo $row['title']?> | <?php echo $row['user_id']?> | <?php echo $row['created_at']?>
    <br>
    <?php echo $row['content']?>
    <br>
    <?php echo "<a href='post_update.php?no={$post_id}'>글수정</a>" ?> <?php echo "<a href='post_delete.php?no={$post_id}'>글삭제</a>" ?>
</html>