<?php
session_start();
if(isset($_SESSION['user']))
{
	 header('Location: account.php');
}
?>
<!DOCTYPE html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
* {
  box-sizing: border-box;
}

.zoom {
  padding: 50px;
  transition: transform .2s;
  width: 20px;
  height: 20px;
  margin: 0 auto;
}

.zoom:hover {
  -ms-transform: scale(1.3); 
  -webkit-transform: scale(1.3); 
  transform: scale(1.3); 
}
</style>
</head>
<html lang="en">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/6/w3.css">
<body class="w3-container">

<div class="w3-container w3-indigo">
<h2>singup form</h2>
</div>


<div class="w3-container w3-pale-blue">
<form  method="GET">
  <label >Username:</label><br>
  <input type="text"  name="username" ><br>
  <label >Password:</label><br>
  <input type="password"  name="password" ><br>
  <label >sir name:</label><br>
  <input type="text"  name="name" ><br>
  <label >member idefication:</label><br>
  <input type="text"  name="code" ><br><br>
 </div>
 
 <div class="w3-container w3-indigo">
 <div class="zoom"> <input type="submit" value="Submit"> </div>
</form> 
 </div>



<div class="footer">
		<div class="container">
	    <b class="copyright">&copy; 2026 rent library </b> All rights reserved.
		</div>
	</div>
	<script src="scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
	<script src="scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
	<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

</body>
</html>

<?php


if(isset($_GET['username']))
{
$username = $_GET['username'];
$password = $_GET['password'];
$name = $_GET['name'];
$code = $_GET['code'];

include  "model/user.php";

	if($code == "MEMB2026" || $code == "LIBR2026")
	{
		if($code == "MEMB2026")
			$type = 0;
		else if($code == "LIBR2026")
			$type = 1;

$appuser= new User($username,$password,$name,$type );

$appuser->signup();


}
}
?>