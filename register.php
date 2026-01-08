<?php

include('db.php');
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $type = 'user';
    $password = $_POST['password'];
    $address = $_POST['address'];

    $sql = "INSERT INTO users (name, email, password, type, address) VALUES ('$name', '$email', '$password','$type', '$address')";
    $result = mysqli_query($conn, $sql);   
    if(!$result){
        echo "Error:{$conn->error}";
    } else {
        $_SESSION['msg'] = "Registration successfully"; 
        header("location: register.php?success=1");
        exit();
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
<?php if(isset($_SESSION['msg'])): ?>
    <div class="alert alert-success text-center">
        <?php
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        ?>
    </div>
<?php endif; ?>

<body>
     <div class="container text-center my-4" style="max-width:600px;">
        <form action="register.php" method="post" class="mb-3">
            
            <input type="text" class="form-control mb-2" name="name" placeholder="Name" required>
            <input type="email" class="form-control mb-2" name="email" placeholder="Email" required>
            <input type="password" class="form-control mb-2" name="password" placeholder="password" required>
            <textarea name="address" placeholder="Address" class="form-control"></textarea>
            <input type="submit" class="loginbutton w-100 btn btn-primary" name="submit" value="Sign Up"> 
            <p>Go for Login :<a href="login.php">login</a></p>
        </form>
     </div>    
</body>
</html>