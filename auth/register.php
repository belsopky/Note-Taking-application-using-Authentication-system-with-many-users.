<?php
require_once '../config/helpers.php';

// لو مسجل دخول مش محتاج يسجل تاني
if(!empty($_SESSION['user_id'])){
    redirect('../notes/index.php');
}

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // sanitize الاول
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // validation
    if(!validateRequired($username)){
        $errors[] = "Username is required";
    } elseif(!validateLength($username, 3, 50)){
        $errors[] = "Username must be between 3 and 50 characters";
    }

    if(!validateRequired($email)){
        $errors[] = "Email is required";
    } elseif(!validateEmail($email)){
        $errors[] = "Invalid email";
    }

    if(!validateRequired($password)){
        $errors[] = "Password is required";
    } elseif(!validateLength($password, 8, 100)){
        $errors[] = "Password must be at least 8 characters";
    }

    if($password !== $confirm){
        $errors[] = "Passwords do not match";
    }

    if(empty($errors)){


        //   ...................       هكمله بعدين لما نعمل الداتابيز
        setFlash('success', "Account created!");
        redirect('login.php');
    }}
    ?>


<!DOCTYPE html>
<html lang="en">



<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>




<body>

<div class="container">
    <div class="form-box">
        <h2>Create Account</h2>

        <?php if(!empty($errors)): ?>
            <div class="errors">
                <?php foreach($errors as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <input type="text" name="username" placeholder="Username"
            value="<?= $username ?? '' ?>">

            <input type="email" name="email" placeholder="Email"
            value="<?= $email ?? '' ?>">

            <input type="password" name="password" placeholder="Password">

            <input type="password" name="confirm" placeholder="Confirm Password">

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>

</div>


</body>


</html>