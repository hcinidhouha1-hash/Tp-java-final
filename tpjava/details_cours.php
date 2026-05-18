<?php
include "config/db.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM cours WHERE id=$id");
$c = $result->fetch_assoc();
?>

<h2><?php echo $c['title']; ?></h2>
<p><?php echo $c['description']; ?></p>

<a href="uploads/<?php echo $c['file']; ?>" download>
Download File 📥
</a><link rel="stylesheet" href="css/style.css">