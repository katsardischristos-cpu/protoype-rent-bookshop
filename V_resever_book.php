<!DOCTYPE html>
<html>
<body>
<?php

/*$books+array(
array("book_id"=>1,  "book_title"=>"book1",  "book_author"=>"author1"),
array("book_id"=>2,  "book_title"=>"book2",  "book_author"=>"author2"),
array("book_id"=>3,  "book_title"=>"book3",  "book_author"=>"author3"),
array("book_id"=>4,  "book_title"=>"book4",  "book_author"=>"author4"),
);*/

?>

<h1> rent books</h1>
<p> select one of the books to rent</p>

<form>
<label for="books">choose a book to rent:</label>
<select name="book" id="books">

<?php


foreach ($appbook->available_books as $x => $y) {
  echo "<option value='";
    echo $y['book_id'];
    echo "'>";
    echo "title: ".$y ['book_title']."author: ".$y['book_author'];
    echo "</option>";
  
}
  </select>
  <br><br>
  <input type="submit" value="Submit">
</form>

</body>
</html>

?>

