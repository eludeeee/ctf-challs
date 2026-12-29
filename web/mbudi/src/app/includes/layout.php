<?php

function header_top($title)
{
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= h($title) ?> — Northwind Portal</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header>
  <h1><a href="/">Northwind Freight Terminal</a></h1>
  <nav>
    <a href="/">Home</a>
    <a href="/reports.php">Reports</a>
    <a href="/staff.php">Staff</a>
    <a href="/search.php">Search</a>
  </nav>
</header>
<main>
<?php
}

function footer()
{
    ?>
</main>
<footer>
  Northwind Freight terminal portal — build 1.4.2
</footer>
</body>
</html>
<?php
}
