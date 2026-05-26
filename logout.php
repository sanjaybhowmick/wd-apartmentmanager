<?php
require_once 'config/config.php';

logActivity("Logout", "Admin logged out");

session_destroy();
header("Location: login.php");
exit();
