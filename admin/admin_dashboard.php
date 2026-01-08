<?php

session_start();
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type'] == "admin"){
        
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
    <link rel="stylesheet" href="css/bootstrap.min.css">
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
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Odit inventore rem fugiat neque? Provident molestias vel saepe error! Nulla nemo minima officia totam autem quaerat itaque voluptate iste quas! Perferendis!</p>
        </div>    
</body>
</html>