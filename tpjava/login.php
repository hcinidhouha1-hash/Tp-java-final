<?php
include "config/db.php";
session_start();

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $user['name'];
        header("Location: dashboard.php");
    }
}
?>

<form method="POST">
<h2>Login</h2>
<input name="email" placeholder="email"><br>
<input name="password" type="password" placeholder="password"><br>
<button name="login">Login</button>
</form>
<style>
    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

body{
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #3351e7, #00f2fe);
}

/* Login Box */
form{
    background: white;
    padding: 40px;
    width: 350px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    animation: fadeIn 0.7s ease;
}

/* Title */
h2{
    text-align: center;
    margin-bottom: 25px;
    color: #333;
    font-size: 32px;
}

/* Inputs */
input{
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 10px;
    transition: 0.3s;
    font-size: 15px;
}

input:focus{
    border-color: #4facfe;
    outline: none;
    box-shadow: 0 0 8px rgba(79,172,254,0.4);
}

/* Button */
button{
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #4facfe, #00c6fb);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover{
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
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