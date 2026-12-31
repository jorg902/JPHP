<?php

//revisar si existe session:
if (session_status() === PHP_SESSION_NONE){
  session_start();
}

if(isset($_SESSION['sesion_nameService'])){
	header('Location: inicio/index.php');
} else {
	header('Location: ../index.php');
}