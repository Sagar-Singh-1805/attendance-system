<?php
session_start();
session_destroy();

// Redirect to role page
header("Location: role.php");
?>