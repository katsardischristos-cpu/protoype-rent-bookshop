<?php
include "model/database.php";
class user{

public $username;
public $password;
public $name;
public $type;

function __construct($username, $password, $name,$type) {
    $this->username = $username;
    $this->password = $password;
	$this->name = $name;
    $this->type = $type;
  }

  function login() {
		$mydb = new database();
$mydb->create_connection();


$sql = "SELECT * FROM users";
$result = mysqli_query($mydb->conn, $sql);
if (mysqli_num_rows($result) > 0) {
  while($row = mysqli_fetch_assoc($result)) {
	  if($row["username"]==$this->username && $row["password"]==$this->password)
	  {
		$_SESSION['user'] = $this->username;
		$_SESSION['type'] = $row["type"];
		header('Location: account.php');  
	  }
  }
} else {
  
}
  }
  function signup() {


$mydb = new database();
$mydb->create_connection();
$sql = "SELECT * FROM users where username = '$this->username'";
$result = mysqli_query($mydb->conn, $sql);

if (mysqli_num_rows($result) > 0) {
 
   
}
 else 
{
  $sql ="INSERT INTO users VALUES ('$this->username', '$this->password', '$this->name', $this->type)";
  if(mysqli_query($mydb->conn, $sql))
  {
	  header('Location: login.php');  
  }
  else
  {
     }
} 
}
}
?>


