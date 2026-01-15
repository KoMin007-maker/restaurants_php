<?php
    session_start();
    include "db.php";
    $sql = "SELECT * from menu_items";
    $result = mysqli_query($conn,$sql);
    if(!$result){
        echo "Error : {$conn->error}";
    } else {
        
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style type="text/css">
        *{
            margin : 0;
            padding : 0;
        } 
        .header {
            background-color: lightcoral;
            padding : 40px;
            text-align: center;
        }
        .header h1 {
            margin-bottom: 10px;
        }
        .header p {
            color : white;
            background-color: blue;
            display : inline-block;
            padding : 10px;
            border-radius: 2px;
        }
        .navbar {
            display: flex;
            padding : 10px;
            background-color: gray;
            justify-content : space-between;
            align-items: center;
        }
        
        .navbar a{
            text-decoration: none;
            padding : 10px;
            background-color: green;
            border-radius: 2px;
            color : white;
        }
        .navbar a:hover{
            color : gold;
        }
        .navbar li:hover{
            transform : scale(1.01);
        }
        .navbar ul li {
            list-style: none;
            display : inline-block;
        }
        .card img {
            width : 300px;
            height : 300px;
            border-radius: 5px;
        }
        .product_card {
            display : flex;
            flex-wrap : wrap;
            padding : 20px;
            justify-content: center;
        }
        .card {
            background: lightcoral;
            margin : 5px;
            text-align : center;
            align-items : center;
            padding : 20px;
            cursor : pointer;
        }

        .card:hover {
            transform : translateY(-5px);
        }
        .card a {
            text-decoration: none;
            background-color : green;
            padding :10px;
            margin-top : 5px;
            display : inline-block;
            color : white;
            border-radius : 5px;
        }
        .card a:hover {
            transform : scale(1.1);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php">Home</a>
        <ul>
            <?php if(!isset($_SESSION['user_id'])){ ?>
                <li><a href="login.php">login</a></li>
                <li><a href="register.php">Registration</a></li>
            <?php } ?> 
            <?php if(isset($_SESSION['user_id'])){ ?>
            <li><a href="admin/admin_dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
            <?php } ?>
        </ul>
    </nav>
   <header class="header">
    <h1>Order Your Favourite Item</h1>
    <hr>
    <?php if(isset($_SESSION['added_message']))
        echo "<p>" .$_SESSION['added_message'] . "</p>";
        unset($_SESSION['added_message']);
    ?>
               
   </header> 
   <section class="product_card">
    <?php while($row=mysqli_fetch_assoc($result)){ ?>
         
        <div class="card">

            

            <img src="images/<?php echo $row['image'] ?>" alt="menu-item">
            <h3><?php echo $row['name'] ?></h3>
            <p><?php echo $row['price']."$" ?></p>
            <?php if(isset($_SESSION['user_id'])){ ?>
                <a href="order_item.php?user_id=<?php echo $_SESSION['user_id'] ?> &menu_id=<?php echo $row['id'] ?>">Order Now</a>
            <?php } ?>
            <?php if(!isset($_SESSION['user_id'])){ ?>
                <a href="login.php">Orders Now</a>
            <?php } ?>      
               
        </div>
    <?php } ?>    
   </section>
</body>
</html>