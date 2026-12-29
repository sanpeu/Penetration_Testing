<?php
    function check_init(string $path): void {
        if (!file_exists($path)) {
            $sql = <<<SQL
            CREATE DATABASE IF NOT EXISTS testWeb;
            USE testWeb;
            CREATE TABLE IF NOT EXISTS member (
                user_id VARCHAR(50) PRIMARY KEY,
                user_pw VARCHAR(100) NOT NULL,
                user_name VARCHAR(50) NOT NULL,
                user_email VARCHAR(100) NOT NULL
            );
            SQL;
            
            $conn = mysqli_connect("localhost", "root", "12341234");
            mysqli_multi_query($conn, $sql);
            mysqli_results_flush($conn);

            $sql = <<<SQL
            CREATE DATABASE IF NOT EXISTS blog;
            USE blog;
            CREATE TABLE IF NOT EXISTS posts (
                id INTEGER AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(100) NOT NULL,
                content VARCHAR(1000) NOT NULL
            );
            SQL;

            mysqli_multi_query($conn, $sql);
            mysqli_results_flush($conn);

            file_put_contents($path, date('Y-m-d H:i:s'));
        }
    }

    function mysqli_results_flush(mysqli $conn): void {
        for (; mysqli_more_results($conn); mysqli_next_result($conn)) {
            if ($result = mysqli_store_result($conn)) {
                mysqli_free_result($result);
            }
        }
    }
    
?>