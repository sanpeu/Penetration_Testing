<?php
    require_once "../common.php";
    $conn = get_conn_blog();
    
    $post_title = $_POST['post_title'];
    $post_content = $_POST['post_content'];

    $sql = "INSERT INTO posts(title, content) VALUES('{$post_title}', '{$post_content}');";
    mysqli_query($conn, $sql);

    header("Location: list.php");
?>