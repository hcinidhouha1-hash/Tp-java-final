<?php
include "config/db.php";

$score = 0;
$result = "";

if(isset($_POST['submit'])){

    $username = $_POST['username'];

    if(isset($_POST['q1']) && $_POST['q1'] == "a") $score++;
    if(isset($_POST['q2']) && $_POST['q2'] == "a") $score++;
    if(isset($_POST['q3']) && $_POST['q3'] == "a") $score++;
    if(isset($_POST['q4']) && $_POST['q4'] == "a") $score++;

    // save in DB
    $sql = "INSERT INTO results(username, score) VALUES('$username', $score)";
    $conn->query($sql);

    $result = "🔥 Bravo $username | Score: $score / 4";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz HTML & CSS</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
        }
        .box{
            width:500px;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }
        button{
            width:100%;
            padding:10px;
            background:#4CAF50;
            color:white;
            border:none;
        }
    </style>
</head>
<body>

<div class="box">

<h2>🧠 Quiz HTML & CSS</h2>

<form method="POST">

<label>Username:</label><br>
<input type="text" name="username" required><br><br>

<p>Q1: HTML is?</p>
<input type="radio" name="q1" value="a"> Language<br>
<input type="radio" name="q1" value="b"> Tool<br><br>

<p>Q2: CSS is used for?</p>
<input type="radio" name="q2" value="a"> Styling<br>
<input type="radio" name="q2" value="b"> Database<br><br>

<p>Q3: Link tag?</p>
<input type="radio" name="q3" value="a"> &lt;a&gt;<br>
<input type="radio" name="q3" value="b"> &lt;img&gt;<br><br>

<p>Q4: Image tag?</p>
<input type="radio" name="q4" value="a"> &lt;img&gt;<br>
<input type="radio" name="q4" value="b"> &lt;pic&gt;<br><br>

<button name="submit">Submit</button>

</form>

<?php if($result != ""): ?>
    <h3><?= $result ?></h3>
<?php endif; ?>

</div>

</body>
<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

body{
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
}

/* Quiz Box */
.box{
    background: white;
    width: 100%;
    max-width: 600px;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    animation: fadeIn 0.8s ease;
}

/* Title */
h2{
    text-align: center;
    margin-bottom: 25px;
    color: #4b4bff;
    font-size: 32px;
}

/* Labels */
label{
    font-weight: bold;
    color: #444;
}

/* Input Username */
input[type="text"]{
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 10px;
    margin-top: 8px;
    margin-bottom: 20px;
    transition: 0.3s;
}

input[type="text"]:focus{
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 8px rgba(102,126,234,0.4);
}

/* Questions */
p{
    margin-bottom: 12px;
    margin-top: 20px;
    font-weight: bold;
    color: #333;
    font-size: 17px;
}

/* Radio buttons */
input[type="radio"]{
    margin-right: 8px;
    margin-bottom: 12px;
}

/* Button */
button{
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 15px;
}

button:hover{
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

/* Result */
h3{
    margin-top: 25px;
    text-align: center;
    background: #e8f5e9;
    color: #2e7d32;
    padding: 15px;
    border-radius: 10px;
}

/* Animation */
@keyframes fadeIn{
    from{
        opacity: 0;
        transform: translateY(20px);
    }
    to{
        opacity: 1;
        transform: translateY(0);
    }
}
</style>