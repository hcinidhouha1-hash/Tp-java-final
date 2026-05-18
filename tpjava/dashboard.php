<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<h1>Welcome <?php echo $_SESSION['user']; ?> 🎓</h1>

<a href="cours.php">Courses</a>
<a href="quiz.php">Quiz</a>
<a href="contact.php">Contact</a>
<a href="logout.php">Logout</a>
<link rel="stylesheet" href="css/style.css">