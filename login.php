<?php
session_start();
if(isset($_SESSION['user']))
{
	 header('Location: account.php');
}
?>
<?php
include  "model/user.php";
if(isset($_GET['username']))
{
$username = $_GET['username'];
$password = $_GET['password'];
$appuser= new User($username,$password,"","");
$appuser->login();
}
include "view/login.html";
?>


