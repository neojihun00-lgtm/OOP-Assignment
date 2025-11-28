<?php
session_start();
require_once 'User.php';
$user = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $loginUser = $user->login($email, $password);
    if ($loginUser) {
        $_SESSION['user'] = $loginUser['username'];
        echo "Login successful! Welcome " . $_SESSION['user'];
        // Redirect to dashboard or home
        // header("Location: dashboard.php");
    } else {
        echo "Invalid email or password!";
    }
}
?>
 <style>
        p,h2{
            color:purple;
            
        }
    </style>

<form method="POST" action="">
    <h2 style="text-align:center">Login</h2> 
   <p style ="text-align:center;"> Email: <input type="email" name="email" required><br><br></p>
   <p style ="text-align:center;"> Password: <input type="password" name="password" required><br><br></p>
    <p style ="text-align:center;"><button type="submit">Login</button></p>
</form>
