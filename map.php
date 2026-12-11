<!DOCTYPE html>
<title> book store prototype</title>
<html lang="en">
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HTML Layout - Flexbox</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
* {box-sizing: border-box;}
body {font-family: Arial, Helvetica, sans-serif;}

/* header */
header {
  background-color: #2A2A9C;
  padding: 20px;
  text-align: center;
  color: white;
}

header h1 {
  font-size: 2.5rem;
}

/* Container for flexboxes */
section {
  display: flex;
}

/* navigation menu */
nav {
  flex: 1;
  background-color: #ccc;
  padding: 15px;
}

/* Style list inside nav menu */
nav ul {
  list-style-type: none;
  padding: 0;
}

/* Style the content */
article {
  flex: 4;
  background-color: #f1f1f1;
  padding: 15px;
}

article h2 {
  font-size: 2rem;
}

/* Style the footer */
footer {
  background-color: #888;
  padding: 10px;
  text-align: center;
  color: white;
}

@media (max-width: 600px) {
  section {
    flex-direction: column;
  }
}
</style>

  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
<style>
* {
  box-sizing: border-box;
}

.menu {
  float: left;
  width: 70%;
  text-align: center;
}

.menu a {
  background-color: #e5e5e5;
  padding: 10px;
  margin-top: 10px;
  display: block;
  width: 100%;
  color: black;
}

.main {
  float: left;
  width: 60%;
  padding: 0 20px;
}

.right {
  background-color: #e5e5e5;
  float: left;
  width: 20%;
  padding: 15px;
  margin-top: 7px;
  text-align: center;
}

@media only screen and (max-width: 620px) {
  /* For mobile phones: */
  .menu, .main, .right {
    width: 100%;
  }
}
</style> 
  
  <style>
body {
  background-image: url('blo.jpg');
  background-repeat: no-repeat;
  background-attachment: fixed; 
  background-size: 100% 100%;
}
</style>


<style>
table, th, td {
  border:2px solid black;
}
</style>

<style>
h1 {
  font-size: 40px;
}
</style>

 <html lang="el">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Χάρτης Leaflet</title>
  <link
    rel="stylesheet"
    href="https://unpkg.com"
  />
  <style>
    #map {
      height: 400px;
      width: 100%;
      border-radius: 8px;
    }
  </style>


</head>
<body>

<?php
session_start();

if(!isset($_SESSION['user']))
{
	 header('Location: login.php');
}

$user = $_SESSION['user'];
$type = $_SESSION['type'];


echo "<br>";
echo "<a href='logout.php?a=1'>Logout,</a>";
if($type == 0)
{
	echo "<a href='emp_look.php'>to see fellow employee,</a>";
	
	echo "<a href='        .php'>  ,</a>";
	
	echo "<a href='        .php'>Remove an book,</a>";
	
    echo "<a href='        .php'>add an book</a>,";
	
	echo "<a href='        .php'>see prices of all books</a>";
	
}
else
{		
}
?>


<header>
<div class="paragraph-main" style="margin-middle:50%;">
           <div class="paragraph" id="paragraph">
           <h1 style="text-align:center;">
		   <p><b>this is a prototype book rent
		   </b></p>
       </div>	 
     </h1>
 </div>	
</header>

<section>
  <nav>
    <ul>
    <div style="overflow:auto">
     <div class="menu">
	  <a class="nav-link active" href="resver_book.php">Rent a book</a>
      <a class="nav-link" href="return.php">Return a book</a>
      <a class="nav-link active" href="account.php">return to account</a>
     </div>
    </div>
    </ul>
 </nav>


   <article>
    <h2>map of our rent book store</h2>
    <?php include 'extra.html'; ?>    
  </article>
</section>


<footer>
<div class="footer">
		<div class="container">
	    <b class="copyright">&copy; 2026 rent library </b> All rights reserved.
		</div>
	</div>
	<script src="scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
	<script src="scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
	<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
</footer>
</body>
</html>

