<?php

session_start();
include("../db.php");
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type'] == "admin"){
        $sql = "SELECT 
                    users.id AS user_id,
                    users.name AS user_name,
                    users.email,
                    users.address,
                    users.phone,
                    menu_items.id AS item_id,
                    menu_items.image,
                    menu_items.name,
                    menu_items.price,
                    menu_items.category,
                    orders.id,
                    orders.status FROM orders JOIN users ON orders.customer_id = users.id JOIN menu_items ON orders.item_id = menu_items.id  
                    ";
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
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <title>Document</title>
    <style>
        *{
            padding : 0;
            margin : 0;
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
            overflow-y: auto;
            overflow-x: auto;
        }

        .main th {
            background-color: blue;
        }
        
        .main tr,th,td {
            padding : 3px;
            text-align: center;
        }

        .main table{
            width : 60rem;
            margin-left: 70px;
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
        .del_success {
            background-color : red;
            margin-left : 30px;
            display : inline-block;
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
            <?php if(isset($_SESSION['success'])): ?>
                <div class="del_success">
                    <?= $_SESSION['success'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success']) ?>
            <?php endif ?>    
            <table>
            <thead>    
                <tr>
                    <th>Customer Id</th>
                    <th>Customer name</th>
                    <th>Customer address</th>
                    <th>Customer email</th>
                    <th>Customer phone</th>
                    <th>Item ID</th>
                    <th>Item image</th>
                    <th>Items Name</th>
                    <th>Items Price</th>
                    <th>Items Category</th>
                    <th>order id</th>
                    <th>order status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody> 
                <?php while($row = mysqli_fetch_assoc($result)){ ?>   
                <tr>
                    <td><?php echo $row['user_id'] ?></td>
                    <td><?php echo $row['user_name'] ?></td>
                    <td><?php echo $row['address'] ?></td>
                    <td><?php echo $row['email'] ?></td>
                    <td><?php echo $row['phone'] ?></td>
                    <td><?php echo $row['item_id'] ?></td>
                    <td><img style="width:100px; height:100px; border-radius:2px; padding: 4px; border:2px solid blue" src="../images/<?php echo $row['image'] ?>"> </td>
                    <td><?php echo $row['name'] ?></td>
                    <td><?php echo $row['price'] ?></td>
                    <td><?php echo $row['category'] ?></td>
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['status'] ?></td>
                    <td>
                        <div class="btn-group">
                        <form class="" action="update_item_status.php" method="post">
                            <input type="text" name="order_id" value="<?php echo $row['id']; ?>" hidden>
                            <select style="background-color: lightgreen;" name="status" id="">
                                <option value="pending">pending</option>
                                <option value="delivered">delivered</option>
                            </select>
                            <input class="ms-2" style="background-color:gray;color:white;" type="submit" name="submit" value="submit">
                        </form>
                        <a href="delete_orders.php?orders_id=<?= $row['id'] ?>" class="btn btn-warning">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
            </table>            
        </div>    
</body>
</html>