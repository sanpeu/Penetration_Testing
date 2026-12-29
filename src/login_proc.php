<?php
    require 'common.php';
    $conn = get_conn();
    
    $user_id = $_POST['id'];
    $user_pw = $_POST['pw'];

    $sql = 'SELECT * FROM member WHERE user_id="' . $user_id . '";';
    $respose = mysqli_query($conn, $sql);

    $row = mysqli_fetch_array($respose);

    if ($row && $user_id == $row['user_id'] && $user_pw == $row['user_pw']) {
        $_SESSION['user'] = $row;
        $_SESSION['user']['user_pw'] = '';
        header('Location: main.php');
    } else {
        header('Location: index.php');
    }
?>