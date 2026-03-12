<?php
session_start();


function redirect($url){
    header("Location: $url");
    exit;}

// لو مش مسجل دخول 
function requireLogin(){
  if(empty($_SESSION['user_id'])){
        redirect('../auth/login.php');
    }
}

function currentUserId(){
    return (int)($_SESSION['user_id'] ?? 0);
}   



// بننظف البياات اللي جايه من الفورم
function sanitize($value){
  return htmlspecialchars(trim($value),ENT_QUOTES, 'UTF-8');}

function validateRequired($value){
    return trim($value)!== '';}

function validateLength($value, $min, $max){
  $len= mb_strlen(trim($value));
    return $len>= $min&& $len <= $max;
}

function validateEmail($email){
    return filter_var($email,FILTER_VALIDATE_EMAIL);
}







function setFlash($type, $message){
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];}

function getFlash(){
  if(!empty($_SESSION['flash'])){
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
    return $flash;
    }
  return null;
  
}


?>
