<?php
require_once '../config/helpers.php';

requireLogin();

if($_SERVER['REQUEST_METHOD'] != 'POST')
    {
    redirect('index.php');
}



$id = $_POST['id'] ?? null;

if(!$id){redirect('index.php');}

setFlash('success', "Note deleted!");
redirect('index.php');
?>
