<!DOCTYPE html>
<html>
<body>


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

