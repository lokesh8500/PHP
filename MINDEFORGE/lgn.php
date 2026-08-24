<?php
session_start();
$con = mysqli_connect("localhost","root","","mindforge");
if(!$con)
{
	die("connection failed");
}
if(isset($_POST["login"]))
{
	$username = $_POST["username"];
	$password = $_POST["password"];
	
	$query = "select * from users where username = '$username'";
	$result = mysqli_query($con,$query);
	
	if(mysqli_num_rows($result) == 1)
	{
		$row = mysqli_fetch_assoc($result);
		if($row["password"] == $password)
		{
			$_SESSION["username"] = $username;
			header("location: dashboard.php");
			exit();
		}
		else
		{
			echo "<h1>incorrect password !";
		}
	}
	else
	{
		echo "<h1>user is not registered !";
	}
}
?>