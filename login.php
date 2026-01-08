<?php

    include('db.php');

    if(isset($_POST['submit'])){
        $email = $_POST['email'];
        $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email= '$email'";
    $result = mysqli_query($conn, $sql);   
    if(!$result){
        echo "Error:{$conn->error}";
    } else {
        if($result->num_rows > 0){
            $row = mysqli_fetch_assoc($result);
            if($row['password'] == $password) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_type'] = $row['type'];
                if($_SESSION['user_id']){
                    if($_SESSION['user_type'] == 'admin'){
                        header("location: admin/admin_dashboard.php");
                        exit();
                    }
                    if($_SESSION['user_type'] == 'user'){
                        header("location: user_dashboard.php");
                    }
                }
            } else {
                echo "Password is wrong";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Document</title>
</head>
<body>
     <div class="container text-center my-4" style="max-width:600px;">
        <form action="login.php" method="post" class="mb-3">
            
            <input type="email" class="form-control mb-2" name="email" placeholder="Email" required>
            <input type="password" class="form-control mb-2" name="password" placeholder="password" required>
            <input type="submit" class="loginbutton w-100 btn btn-primary" name="submit" value="Log in"> 
            <p>Go for Login :<a href="register.php">Register</a></p>
        </form>
     </div>    
</body>
</html>