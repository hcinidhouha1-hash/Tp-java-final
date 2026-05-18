<?php
include "config/db.php";

$message_status = "";

if(isset($_POST['send'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact(name, email, message)
            VALUES('$name', '$email', '$message')";

    if($conn->query($sql)){
        $message_status = "✔ Message sent successfully!";
    } else {
        $message_status = "❌ Error sending message!";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            padding:40px;
        }
        .box{
            background:white;
            padding:20px;
            width:300px;
            border-radius:10px;
            box-shadow:0 0 10px #ccc;
        }
        input, textarea{
            width:100%;
            margin-bottom:10px;
            padding:8px;
        }
        button{
            background:green;
            color:white;
            padding:10px;
            border:none;
            width:100%;
            cursor:pointer;
        }
        .msg{
            margin-bottom:10px;
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="box">

    <h2>📩 Contact</h2>

    <?php if($message_status != ""): ?>
        <div class="msg"><?php echo $message_status; ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Nom" required>

        <input type="email" name="email" placeholder="Email" required>

        <textarea name="message" placeholder="Message" required></textarea>

        <button type="submit" name="send">Envoyer</button>

    </form>

</div>

</body>
</html><link rel="stylesheet" href="css/style.css">