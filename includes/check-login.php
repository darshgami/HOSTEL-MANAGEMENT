<?php
function check_login()
{
if(strlen($_SESSION['id'])==0)
	{	
		$uri = $_SERVER['PHP_SELF'];
		if (strpos($uri, '/admin/') !== false) {
			header("Location: index.php");
		} else {
			header("Location: ../index.php");
		}
		exit;
	}
}
?>