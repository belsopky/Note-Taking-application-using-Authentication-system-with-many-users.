<?php
require_once '../config/helpers.php';

//بنمسح كل بيانات الـ session
$_SESSION = [];
session_destroy();

redirect('login.php'); ?>