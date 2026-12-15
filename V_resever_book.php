<!DOCTYPE html>
<html>
<title> book store prototype</title>
<body>
<h1>Reserve a book</h1>

<p>Available books for reservation</p>

<form>
  <label for="book_choice">Choose a book:</label>
  <select name="book_choice" id="book_choice">
 <?php

 foreach ($appbook->available_books as  $y) {
	echo  "<option value='";
	echo $y['book_id'];
	echo "'>";
	echo "Title: ".$y['book_title']." Author: ". $y['book_author'];
	echo "</option>";
}

?> 
  
  </select>
  <br><br>
 <a class="nav-link active" href="temp.php">sumbit</a>
</form>



</body>
</html>
