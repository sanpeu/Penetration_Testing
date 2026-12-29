<?php
    require_once "../common.php";
    $conn = get_conn_blog();
    $sql = "SELECT * FROM posts ORDER BY id DESC;";
    
    $result = mysqli_query($conn, $sql);
?>

<html>
    <a href="../main.php">메인페이지</a>
    <a href="post.html">글쓰기</a>
    <?php while($row = mysqli_fetch_array($result)) {?>
        <div>
            <?php echo "<a href='view.php?no={$row['id']}'>{$row['title']}</a>"?>
        </div>
    <?php } ?>
</html>
