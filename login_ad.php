<?php
include'db.php';


if($_SERVER['REQUEST_METHOD']=='POST'){
    $username=$_POST['username'];
    $password=$_POST['password'];

    $sql="SELECT username,password FROM admin WHERE username='$username' and password='TKS123' ";
    $result  = mysqli_query($conn,$sql);
    $row = $result->fetch_assoc();

    if($row['password'] ==$password ){
        header('Location:Table_form.html'); 
    }
    if($row['password'] != $password ){
        header('Location:ad_log_err.html'); 
    }
}

?>