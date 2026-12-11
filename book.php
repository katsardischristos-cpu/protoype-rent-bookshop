<?php
include "model/database.php";
class Book{

public $book_id;
public $book_title;
public $book_author;
public $book_status;
public $available_books = array();

/*function __construct($username, $password, $name,$type) {
    $this->username = $username;
    $this->password = $password;
	$this->name = $name;
    $this->type = $type;
  }
*/

 // Method to login
  function search_books() {
	

		$mydb = new database();

		$mydb->create_connection();


		$sql = "SELECT * FROM books where book_status=0";
		$result = mysqli_query($mydb->conn, $sql);

// Process the result set
		if (mysqli_num_rows($result) > 0) {
  // Output data of each row
			while($row = mysqli_fetch_assoc($result)) 
			{
				array_push($this->available_books,array("book_id"=>$row["book_id"],"book_title"=>$row["book_title"], "book_author"=>$row["book_author"]));
			}
			
    }
 else {
	 echo "NOT";
	 die();
  
}



  }

 function reserve($book_choice,$username, $reserve_date )
 {
$mydb = new database();

$mydb->create_connection();


$sql = "SELECT * FROM books where book_id = $book_choice and book_status=0";
$result = mysqli_query($mydb->conn, $sql);

// Process the result set
if (mysqli_num_rows($result) > 0) {
 

  $sql ="INSERT INTO transactions VALUES 
  ('$username', $book_choice, $reserve_date, 0, 0,0, 1)";
  

  
  if(mysqli_query($mydb->conn, $sql))
  {
	  
	  
	$sql = "UPDATE books SET book_status = 1 WHERE book_id = $book_choice";
	if(mysqli_query($mydb->conn, $sql))
	{
	  header('Location: account.php');  
	}
  }
  else
  {
	  
  }
}
else
{
header('Location: reserve_new.php');  	
} 

	 
 }
}


?>


