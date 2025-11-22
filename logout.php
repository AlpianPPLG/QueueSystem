<?php
session_start();
require_once 'src/helpers.php';
session_destroy();
redirect('login.php');
?>
