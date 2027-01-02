<?php
    require_once "../common.php";
    include_once "to_main.php";
    $conn = get_conn();
    
    $post_title = $_POST['post_title'];
    $post_content = $_POST['post_content'];
    $user = $_SESSION['user'];

    $sql = "INSERT INTO posts(title, content, user_id) VALUES('{$post_title}', '{$post_content}', '{$user['user_id']}');";
    mysqli_query($conn, $sql);

    to_main();
    exit;
?>