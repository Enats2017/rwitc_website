
<?php
session_start();
unset($_SESSION['session_data']);

header("Location:index.php");
?>
