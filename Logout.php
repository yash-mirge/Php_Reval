<?php 

session_start();

include 'Db.php';

session_destroy();

header("Location:Login.php");


?>