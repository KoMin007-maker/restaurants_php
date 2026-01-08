<?php
session_start();
include "../db.php";
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type']=='admin'){
        if(isset($_POST['submit'])){
            $status = $_POST['status'];
            $order_id = $_POST['order_id'];
            $sql = "UPDATE orders SET status='$status' WHERE id='$order_id' ";
            $result = mysqli_query($conn,$sql);
            if(!$result){
                echo "Error: {$conn->error}";
            } else {
                header("location:view_order_items.php");
            } 
            }
    }
    if($_SESSION['user_type']=='user'){

    }
}
?>