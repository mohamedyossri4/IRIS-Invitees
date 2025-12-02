<?php
session_start();
unset($_SESSION['id']);
$_SESSION = array();
session_destroy();
header("location: ../");