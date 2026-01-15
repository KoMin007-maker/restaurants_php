<?php 

session_start();
include "../db.php";
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type']=='admin'){
        if(isset($_GET['orders_id'])){
            $orders_id = $_GET['orders_id'];
            $sql = "DELETE from orders WHERE id='$orders_id'";
            $result = mysqli_query($conn,$sql);
            if(!$result){
                echo "Error:{$conn->error}";
            } else {
                $_SESSION['success']='this order delete successfully';
                header("location:view_order_items.php");
                exit();
            }
        } else {
            echo "go for user dashboard";
        }
    } else {
        header("location: ../index.php");
    }
}

?>