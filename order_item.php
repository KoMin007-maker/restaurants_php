<?php

session_start();
include "db.php";
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type']=='user'){
        if(isset($_GET['user_id']) && isset($_GET['menu_id'])){
            $user_id = $_GET['user_id'];
            $item_id = $_GET['menu_id'];
            $status = "pending";
            $sql = "INSERT into orders(customer_id,item_id,status) VALUES ('$user_id','$item_id','$status')";
            $result = mysqli_query($conn,$sql);
            if(!$result){
                echo "Error: $conn->error";
            } else {
                $_SESSION['added_message'] = "order added successfully";
                header("location:index.php");
                exit();
            }
        }
    }
    if($_SESSION['user_type']=='admin'){
        header('location: admin/admin_dashboard.php');
    }
} else {
    header('location: login.php');
} 

?>
