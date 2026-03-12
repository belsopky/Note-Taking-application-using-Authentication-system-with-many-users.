<?php

#صل على النبي# 

//rooooooooooot

require_once 'config/helpers.php';

if(!empty($_SESSION['user_id']))
  {
  redirect('notes/index.php');
}


redirect('auth/login.php');



?>
