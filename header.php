<?php session_start(); ?>
<nav>
<a href="index.php">Home</a>
<a href="books.php">Books</a>
<a href="contact.php">Contact</a>
<?php if(isset($_SESSION['user'])) { ?>
<a href="dashboard.php">Dashboard</a>
<?php } else { ?>
<a href="login.php">Login</a>
<?php } ?>
</nav>
