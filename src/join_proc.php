<?php
    require_once 'common.php';
    $conn = get_conn();

    $user_id = $_POST['id'];
	$user_pw = $_POST['pw'];
    $user_name = $_POST['name'];
    $user_email = $_POST['email'];
    
    if ($user_id && $user_pw && $user_name && $user_email) {
        $sql_table = 'member';
        $sql = "INSERT INTO {$sql_table} VALUES ('{$user_id}', '{$user_pw}', '{$user_name}', '{$user_email}');";

        $respose = mysqli_query($conn, $sql);
    }
    
    echo '<a href="index.php">로그인 화면</a>';
?>
