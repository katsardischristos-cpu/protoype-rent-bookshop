<?php
session_start();

if(!isset($_GET['a']))
{
	header("Location: account.php");
}
else
{
 session_destroy();
 header('Location: login.php');
}
?>