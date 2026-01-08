<?php

session_start();
include("../db.php");
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type'] == "admin"){
        if(isset($_POST['submit'])){
            $image = $_FILES['image']['name'];
            $temp_location = $_FILES['image']['tmp_name'];
            $tar_location = "../images/";
            $name = $_POST['name'];
            $price = $_POST['price'];
            $category = $_POST['category'];

            $sql = "INSERT INTO menu_items (image, name, price, category) VALUES ('$image', '$name', '$price', '$category')";
            $result = mysqli_query($conn, $sql);
            if(!$result){
                echo "Error:{$conn->error}";
            } else {
                move_uploaded_file($temp_location, $tar_location.$image);
                $_SESSION['success_msg'] ="Add items successfully";
                header("location: add_items.php");
                exit();
            }
        }
    }
    if($_SESSION['user_type'] == "user"){
        header("location: ../user_dashboard.php");
} 
} else {
    header("location: ../login.php");
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <title>Document</title>
    <style>
        body {
            margin : 0;
        }
        .header {
            padding : 30px;
            background-color: black;
            color: white;
            border : none;
            top : 0;
            text-align: right;
        }
        .header a {
            text-decoration : none;
            color : white;
            background: red;
            padding : 10px;
            border-radius: 5px;
        }
        .main {
            margin-left : 280px;
            margin-top : 10px;
        }

        .submit_btn {
            background-color: blue;
            color : white;
        }
        .main form {
            background-color : lightcyan;
            padding : 30px;
            margin-right : 20px;
            text-align: center;
        }
        .main input {
            padding : 20px;
            border : 2px solid blue;
            display : block;
            margin : 10px 0 5px 450px;
        }
        .sidebar {
            background-color: black;
            color : white;
            position : fixed;
            top : 0;
            height: 100%;
            width : 20%;
            border : 1px solid white;
            text-align: center;
        }
        .sidebar a {
            text-decoration: none;
            display: block;
            padding : 30px 10px;
            margin : 0;     
        }

        .sidebar a:hover {
            transform: scale(1.1);
        }
        .sidebar a:active {
            background-color: gray;
        }

        .message {
            color : green;
            padding : 10px;
        }
    </style>
</head>
<body>
    <div class="header">
           <a href="../logout.php">Logout</a>
        </div>
        <div class="sidebar">
            <a href="admin_dashboard.php">Admin Dashboard</a>
            <a href="add_items.php">Add Menu_Items</a>
            <a href="views_items.php">View Menu_Items</a>
            <a href="view_order_items.php">View Orders</a>
        </div>
        <div class="main">
            <form action="add_items.php" enctype="multipart/form-data" method="post">
        <?php
        if(isset($_SESSION['success_msg'])){
            echo '<div class="alert alert-success text-center">' .$_SESSION['success_msg']. '</div>';
            unset($_SESSION['success_msg']);
        }
    ?>
                Upload Item Image:<input class="" type="file" name="image">
                Enter Item Name:<input type="name" class="" name="name">
                Enter Item Price:<input type="number" name="price" step="0.01">
                Enter Item Category:<input type="text" name="category">
                <input class="submit_btn" type="submit" name="submit" value="add item">
            </form>
        </div>    
</body>
</html>