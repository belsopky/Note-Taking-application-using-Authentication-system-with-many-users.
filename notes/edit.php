<?php

require_once '../config/helpers.php';

requireLogin();
$errors = [];

$id = $_GET['id'] ?? null;

if(!$id){
    redirect('index.php');
}


if($_SERVER['REQUEST_METHOD']== 'POST')
    {

    $title=sanitize($_POST['title']?? '');
    $content= sanitize($_POST['content'] ?? '');

    if(!validateRequired($title)){
        $errors[] = "Title is required";
    } elseif(!validateLength($title,1,200)){
        $errors[]= "Title is too long";
    }

    if(!validateRequired($content)){$errors[]= "Contentis required";}

      //  مفيش اخطاء نكمل
    if(empty($errors)){

                                              //eldaata base update
        setFlash('success',"Note updated!");
        redirect('index.php');
    }
}

//teast maqat 
$note = [
    'title'=> 'Test Note',
    'content'=> 'Test Content'
];
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit--Note</title> 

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

    <h2 class="page-title">EditNote</h2>

    <?php if(!empty($errors)): ?>
        <div class="errors">
            <?php foreach($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= $id ?>" class="note-form">
        <input type="text" name="title" placeholder="Title"
        value="<?= $title ?? $note['title'] ?>">

        <textarea name="content" placeholder="Write your note here..."
        rows="8"><?= $content ?? $note['content'] ?></textarea>

        <button type="submit">Update Note</button>
    </form>


</div>



</body>

</html>
