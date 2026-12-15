<?php
include "model/database.php";
class user{

public $username;
public $password;
public $hash;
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
	  
  if($row["username"]==$this->username && password_verify($this->password, $row["password"]))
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

$sql = "SELECT * FROM users where username=?";
$prepared=mysqli_prepare ($mydb->conn,$sql);
mysqli_stmt_bind_param($prepared,"s",$this->username);
mysqli_stmt_execute($prepared);
$result=mysqli_stmt_get_result($prepared);

if (mysqli_num_rows($result) > 0) {
 
   
}
 else 
{
	$this->hash=password_hash($this->password,PASSWORD_DEFAULT);
  $sql ="INSERT INTO users VALUES ('$this->username', '$this->hash', '$this->name', $this->type)";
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

