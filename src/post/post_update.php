<?php
    require_once '../common.php';
    include_once '../login_check.php';

    $post_id = $_GET['no'];
    $user = $_SESSION['user'];

    $conn = get_conn();
    $sql = "SELECT * FROM posts WHERE id='{$post_id}'";
    $result = mysqli_query($conn, $sql);
    
    $post = mysqli_fetch_array($result);
    
    if ($post['user_id'] != $user['user_id']) {
        header("Location: list.php");
        exit;
    }

    if (isset($_POST['post_title']) && isset($_POST['post_content'])) {
        $title = $_POST['post_title'];
        $content = $_POST['post_content'];
        $sql = "UPDATE posts SET title = '{$title}', content = '{$content}' WHERE id = {$post['id']};";
        mysqli_query($conn, $sql);
        echo "<script>location.href='list.php'</script>";
        exit;
    }
?>

<!DOCTYPE html>
<html>
    <body>
        <?php echo "<form action='post_update.php?no={$post_id}' method='POST'>" ?>
            <input type="text" name="post_title" value="<?php echo $post['title']?>"><br>
            <textarea name="post_content"><?php echo $post['content']?></textarea><br>
            <input type="submit" value="글수정">
        </form>
    </body>
</html>