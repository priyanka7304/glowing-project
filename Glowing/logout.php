<?php
	session_start();
	include 'conn.php';
	if(!empty($_SESSION['user_id']))
	{
		session_destroy();
		header("location:index.php");
	}
?>