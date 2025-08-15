<?php
session_start();
include 'db.php';

if (isset($_POST['submit'])) 
     $username = $_POST['username'];
     $password = $_POST['password'];

     $query = "SELECT username,password From staff where username='$username' and password='$password'";
     $result = mysqli_query($conn,$query);

        $row = $result->fetch_assoc();

        if($row['password'] ==$password ){
            header('Location:staff_view_table.php'); 
        }
        if($row['password'] != $password ){
            header('Location:st_log_err.html'); 
        }
$conn->close();
?>