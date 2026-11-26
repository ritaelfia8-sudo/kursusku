<?php
require 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
csrf_check();
if (!empty($_SESSION['user_id'])) clear_remember($pdo, $_SESSION['user_id']);
else clear_remember($pdo);
$_SESSION = [];
session_destroy();
session_start();
flash('success', 'Kamu sudah logout.');
redirect('login.php');
