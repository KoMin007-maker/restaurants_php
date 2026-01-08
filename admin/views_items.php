<?php

session_start();
include("../db.php");
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type'] == "admin"){
        $sql = "SELECT * FROM menu_items";
        $result = mysqli_query($conn, $sql);
        if(!$result){
            echo "Error:{$conn->error}";
        } else {
            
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
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Document</title>
    <style>
        *{
            padding : 0;
            margin : 0;
            overflow-x: hidden;
        }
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

        .main th {
            background-color: blue;
        }
        
        .main tr,th,td {
            padding : 3px;
            text-align: center;
        }

        .main table{
            width : 90%;
            margin-left: 30px;
            border-collapse : collapse;
        }

        .main tr:nth-child(even){
            background-color: gray;
        }
        .main tr:nth-child(odd){
            background-color: lightgray;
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
            <table>
            <thead>    
                <tr>
                    <th>ID</th>
                    <th>image</th>
                    <th>Items Name</th>
                    <th>Items Price</th>
                    <th>Items Category</th>
                </tr>
            </thead>
            <tbody> 
                <?php while($row = mysqli_fetch_assoc($result)){ ?>   
                <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><img style="width:100px; height:100px; border-radius:2px; padding: 4px; border:2px solid blue" src="../images/<?php echo $row['image'] ?>"> </td>
                    <td><?php echo $row['name'] ?></td>
                    <td><?php echo $row['price']." $" ?></td>
                    <td><?php echo $row['category'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
            </table>            
        </div>    
</body>
</html>