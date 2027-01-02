<?php
    require_once '../common.php';
    include_once '../login_check.php';
    include_once 'to_main.php';

    $post_id = $_GET['no'];
    $user = $_SESSION['user'];

    $conn = get_conn();
    $sql = "SELECT * FROM posts WHERE id='{$post_id}'";
    $result = mysqli_query($conn, $sql);
    
    $post = mysqli_fetch_array($result);
    
    if ($post['user_id'] == $user['user_id']) {
        $sql = "DELETE FROM posts WHERE id='{$post_id}'";
        mysqli_query($conn, $sql);
    }
    
    // header("Location: {$_SERVER['DOCUMENT_ROOT']}/main.php");
    to_main();
    exit;
?>