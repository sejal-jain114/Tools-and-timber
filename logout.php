<?php
session_start();
session_destroy();
header("Location:furniture.php");
exit();

?>