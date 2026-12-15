<?php

session_start();
if(!isset($_SESSION['user']))
{
	 header('Location: login.php');
}

?>


<?php

include  "model/user.php";
$appbook->new book();

if(isset($_GET['book_choice']))
{
$book_choice = $_GET['book_choice'];

$appbook->reserve($book_choice,$_SESSION['user'],date("Y/m/d") );
}
else
{
$appbook->search_books();
include "view/V_resever_book.php";
}

?>


