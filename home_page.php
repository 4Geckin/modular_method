<!DOCTYPE html>
<html lang="en">
<head>
<title>Glen Gio C. Tabasan</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
* {
  box-sizing: border-box;
}

body {
  font-family: Arial, Helvetica, sans-serif;
}

/* Style the header */
header {
  background-color: #050202ff;
  padding: 30px;
  text-align: center;
  font-size: auto;
  color: white;
  height: 100px;
}

/* Create two columns/boxes that floats next to each other */
nav {
  float: left;
  width: 20%;
  height: 400px; /* only for demonstration, should be removed */
  background: #1e1e1e;
  padding: 20px;
}

/* Style the list inside the menu */
nav ul {
  list-style-type: none;
  padding: 0;
}
nav ul li {
  margin-bottom: 15px;
}
nav ul li a {
  color: #ccc;
  text-decoration: none;
  font-size: 18px;
  font-weight: 500;
  padding: 10px;
  display: block;
  border-radius: 6px;
  transition: 0.3s;
}

article {
  float: right;
  padding: 20px;
  width:80%;
  background-color: #413e3eff;
  height: 400px; /* only for demonstration, should be removed */
}

/* Clear floats after the columns */
section::after {
  content: "";
  display: table;
  clear: both;
}

/* Style the footer */
footer {
  background-color: #050202ff;
  padding: 10px;
  text-align: center;
  color: white;
}

/* Responsive layout - makes the two columns/boxes stack on top of each other instead of next to each other, on small screens */
@media (max-width: 600px) {
  nav, article {
    width: 100%;
    height: auto;
  }
}
</style>
</head>
<body>
<header>
  <h2>Syudad</h2>
</header>

<section>
  <nav>
    <ul>
      <li><a href="home_page.php?page=cagayan">Cagayan De Oro</a></li>
      <li><a href="home_page.php?page=butuan">Butuan</a></li>
      <li><a href="home_page.php?page=cogon">Cogon</a></li>
      <li><a href="home_page.php?page=bulua">Bulua</a></li>
    </ul>
  </nav>
  
  <article>
   <!-- content area -->
    <?php
    if (isset($_GET['page'])){
        $page=$_GET['page'];
        switch ($page){
            case 'cagayan':
                include 'cagayan.php';
                break;
            case 'butuan':
                include 'butuan.php';
                break;
            case 'cogon':
                include 'cogon.php';
                break;
            case 'bulua':
                include 'bulua.php';
                break;
        }
    }
    ?>
  </article>
</section>

<footer>
  <p>Footer</p>
</footer>

</body>
</html>
