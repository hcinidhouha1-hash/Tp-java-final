<?php
include "config/db.php";

$result = $conn->query("SELECT * FROM cours");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
    <title>Courses</title>
</head>
<body>

<h1>📚 Available Courses</h1>

<div class="container">

<?php while($c = $result->fetch_assoc()){ ?>

    <div class="card">
        <h2><?php echo $c['title']; ?></h2>

        <p>
            <?php echo substr($c['description'], 0, 120); ?>...
        </p>

        <a href="details_cours.php?id=<?php echo $c['id']; ?>">
            📖 View Course
        </a>
    </div>

<?php } ?>

</div>

</body>
</html>
<link rel="stylesheet" href="css/style.css">