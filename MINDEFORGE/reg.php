<?php
$con = mysqli_connect("localhost","root","","mindforge");
if(!$con)
{
	die("connection failed");
}
if(isset($_POST["registration"]))
{
	$username = $_POST["username"];
	$email = $_POST["email"];
	$password = $_POST["password"];
	$role = $_POST["role"];
	$semester = $_POST["semester"];
	$department = $_POST["department"];
	
	$check = "select * from users where username='$username'";
	$result = mysqli_query($con,$check);
	
	if(mysqli_num_rows($result) > 0)
	{
		die("username already exists !!!");
	}
	
	$query = "insert into users (username,email,password,role,semester,department) values ('$username','$email','$password','$role','$semester','$department')";
	
	if(mysqli_query($con,$query))
	{
		header("location: login.php");
	}
	else
	{
		echo "registration failed";
	}
}
?>