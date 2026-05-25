<?php

include("config.php");

$msg = "";

if(isset($_POST['login'])){

if($_POST['username'] == $user &&
$_POST['password'] == $pass){

$_SESSION['user'] = $_POST['username'];

header("Location: dashboard.php");

}
else{
$msg = "Invalid Username or Password!";
}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

</head>

<body>

<h2>Login System</h2>

<form method="post">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>

<?php echo $msg; ?>

</body>
</html>
