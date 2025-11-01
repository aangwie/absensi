<?php
session_unset(); session_destroy();
require_once __DIR__ . '/functions.php';
session_unset(); session_destroy();
// after logout, redirect to login page
header('Location: login.php');
exit;
