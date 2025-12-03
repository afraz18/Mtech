<?php

session_start();
 

$_SESSION = array('user');
 
session_destroy();
 
header("location: login.php");
exit;
