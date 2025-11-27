<?php
session_start();

// Cierro la sesión y vuelvo al login
session_unset();
session_destroy();

header("Location: index.php");
exit;
?>