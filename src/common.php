<?php
    session_start();
    
    const HOST = "localhost";
    const USER = "root";
    const PASSWORD = "12341234";

    function get_conn(): ?mysqli{
        static $conn = null;
        $db = "testWeb";

        if ($conn == null) {
            $conn = mysqli_connect(HOST, USER, PASSWORD, $db);
        }
        
        return $conn;
    }
?>