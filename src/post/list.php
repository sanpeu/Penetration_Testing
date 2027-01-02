<?php
    require_once __DIR__ . "/../common.php"; 
    $conn = get_conn();

    $search = $_POST['search'] ?? "";
    $sql = "SELECT * FROM posts WHERE title LIKE '%{$search}%'ORDER BY id DESC;";
    
    $result = mysqli_query($conn, $sql);
?>

<html>
    <!-- <a href="../main.php">메인페이지</a> -->
    <a href="/post/post.php">글쓰기</a>
    <?php while($row = mysqli_fetch_array($result)) {?>
        <div>
            <?php echo "<a href='post/view.php?no={$row['id']}'>{$row['title']}</a>"?>
        </div>
    <?php } ?>
    
    <form action="main.php" method="POST">
        <input type="text" name="search" placeholder="검색어입력">
        <input type="submit" value="검색">
    </form>
</html>
