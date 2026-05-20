<?php
session_start();
include 'config/Database.php';
include 'classes/User.php';

$db = (new Database())->connect();
$user = new User($db);

if(isset($_POST['login'])){
    $user->username = $_POST['username'];
    $user->password = $_POST['password'];

    $result = $user->login();

    if($result){
        $_SESSION['user'] = $result['username'];
        $_SESSION['role'] = $result['role'];

        header("Location: index.php");
    } else {
        $error = "Invalid login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: url('assets/pres.jpg') no-repeat center center fixed;
    background-size: cover;
}
h3{
    font-family: 'Times New Roman', Times, serif;
    font-size: 38px;
}
p{
    font-family: 'Times New Roman', Times, serif;
    font-size: 20px;
}
.card {
    background-color: rgba(255, 255, 255, 0.1); /* transparent white */
    backdrop-filter: blur(10px); /* glass effect (optional but nice) */
    -webkit-backdrop-filter: blur(10px); /* for Safari */
    border: 1px solid rgba(255, 255, 255, 0.3);
}
.card {
    background: transparent;
    border: none;
}
</style>


</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width: 350px; border-radius: 15px;">

    <h3 class="mb-3 text-center">Campus Chronicles</h3>
    <p class="text-center text-muted">Login to your account</p>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="username" class="form-control mb-3" placeholder="username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button name="login" class="btn btn-primary w-100">Login</button>
    </form>

</div>

</body>
</html>