<?php
require_once '../config/helpers.php';

requireLogin();

$errors = [];



if($_SERVER['REQUEST_METHOD']== 'POST'){

    $title = sanitize($_POST['title'] ?? '');
    $content = sanitize($_POST['content'] ?? '');

    if(!validateRequired($title)){
        $errors[] = "Title is required";
    } elseif(!validateLength($title, 1, 200)){
        $errors[] = "Title is too long";
    }

    if(!validateRequired($content)){
        $errors[] = "Content is required";
    }


    // لو مفيش اخطاء نكمل
    if(empty($errors)){


        // هكمله بعدين لما عمل الداتابيز
        setFlash('success', "Note created!");
        redirect('index.php');
    }
}




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Note</title>


    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>





<nav>
    <span>📝 My Notes</span>
    <div>

        <a href="index.php">Back</a>
        <a href="../auth/logout.php">Logout</a>

    </div>

</nav>



<div class="notes-container">

    <h2 class="page-title">New Note</h2>

    <?php if(!empty($errors)): ?>

        <div class="errors">
            <?php foreach($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
        
    <?php endif; ?>

    <form method="POST" action="create.php" class="note-form">
        <input type="text" name="title" placeholder="Title"
        value="<?= $title ?? '' ?>">

        <textarea name="content" placeholder="Write your note here..."
        rows="8"><?= $content ?? '' ?></textarea>

        <button type="submit">Save Note</button>
    </form>

</div>



</body>

</html>
