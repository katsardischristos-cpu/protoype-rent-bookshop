<?php

class database{
  public $conn;
  function create_connection()
  {
	$this->conn = mysqli_connect("localhost", "root", "", "homework1");
	if (!$this->conn) {
		die("Connection failed: " . mysqli_connect_error());
	}
  }

}

?>







