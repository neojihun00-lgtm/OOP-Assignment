<?php
require_once 'User.php';
$user = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($user->register($username, $email, $password)) {
        echo "Registration successful. <a href='login.php'>Login here</a>";
    } else {
        echo "Error! User might already exist.";
    }
}

?>
<style>
    p,h2{
        color:purple;
    }
</style>
<form method="POST" action="">
    <h2 style="text-align:center">Create Account</h2>
    <p style="text-align:center"> Username: <input type="text" name="username" required><br><br></p>
    <p style="text-align:center"> Email: <input type="email" name="email" required><br><br></p>
    <p style="text-align:center"> Password: <input type="password" name="password" required><br><br></p>
    <p style="text-align:center"><button type="submit">Register</button></p>
</form>
