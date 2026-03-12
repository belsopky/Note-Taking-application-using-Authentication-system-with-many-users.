<?php
require_once '../config/helpers.php';

// لو مسجل دخول مش محتاج يلوجين تاني
if(!empty($_SESSION['user_id'])){
    redirect('../notes/index.php');
}

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if(!validateRequired($email)){
        $errors[] = "Email is required";
    } elseif(!validateEmail($email)){
        $errors[] = "Invalid email";
    }

    if(!validateRequired($password)){
        $errors[] = "Password is required";
    }
              
    if(empty($errors)){
        // session مؤقتة للتيست بس
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = "testuser";
        redirect('../notes/index.php');
    }
}






$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <div class="form-box">
        <h2>Welcome Back</h2>

        <?php if($flash): ?>
            <div class="<?= $flash['type'] ?>">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($errors)): ?>
            <div class="errors">
                <?php foreach($errors as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="email" name="email" placeholder="Email"
            value="<?= $email ?? '' ?>">

            <input type="password" name="password" placeholder="Password">

            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
</div>

</body>
</html>