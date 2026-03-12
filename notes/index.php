
<?php
require_once '../config/helpers.php';

              // روح للوج ان
requireLogin();

$flash = getFlash();

?>



<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>|My--Notes|</title>

    <link rel="stylesheet" href="../assets/css/style.css">

 </head>





<body>

    <nav>
        <span>||📝|| My Notes</span>
        <div>
            <span>Hello, <?= sanitize($_SESSION['username'] ?? '') ?></span>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>

    <div class="notes-container">

        <?php if($flash): ?>

            <div class="<?= $flash['type'] ?>">
                <?= $flash['message'] ?>
            </div>

        <?php endif; ?>

        <div class="notes-header">
            <h2>My Notes</h2>
            <a href="create.php"
             class="btn">+ New Note</a>
        </div>


     <div class="notes-grid">

        <div class="note-card">
            <h3>Test Note</h3>
            <p>Test Content goes here...</p>

            <div class="note-actions">
                <a href="edit.php?id=1" class="btn-edit">Edit</a>

                <form method="POST" action="delete.php">
                    <input type="hidden" name="id" value="1">
                    <button type="submit" class="btn-delete">Delete</button>
                </form>
            </div>
        </div>
    
    </div>
    </div>


</body>


</html>

