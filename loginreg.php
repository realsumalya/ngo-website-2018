<?php session_start(); ?>
<?php require('DB_CONFIG/config.php'); ?>
<?php
	if (isset($_SESSION['uid'])) 
  	{
    	header("location: user.php");
  	}

	if(isset($_POST['subReg']))
	{
		$name=$_POST['name'];
		$dob=$_POST['dob'];
		$ph_no=$_POST['phone'];
		$email_id=$_POST['email'];
		$address=$_POST['address'];
		$password=$_POST['pwd'];
		
		$fileName = basename($_FILES['ftu']['name']);
		$uploadAt = "uploads";
		$uploadPath = $uploadAt."/".$fileName;
		$fileType = pathinfo($uploadPath, PATHINFO_EXTENSION);

		if (!file_exists($uploadAt)) 
		{
			mkdir($uploadAt);
		}

		if (empty($fileName)) 
		{
			echo "";
		}
		else if ($fileType == "jpg" || $fileType == "png" || $fileType == "jpeg") 
		{
			if(move_uploaded_file($_FILES['ftu']['tmp_name'], $uploadPath))
			{
				$con=new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
				if($con->connect_error)
				{
					die($con->connect_error);			
				}
				else
				{
					$sql = "INSERT INTO user(name, dob, photo, ph_no, email_id, address, password) VALUES ('$name', '$dob', '$uploadPath', '$ph_no', '$email_id', '$address', '$password')";
					$con->query($sql);
					$res = $con->affected_rows;
					if($res > 0)
					{
						echo "<script>alert('Registration Successful...'); window.location='sign.php';</script>";
					}
					else
					{
						echo "<script>alert('Error! Try Again...'); window.location='sign.php';</script>";
					}
				}
				$con->close();
			}
			else
			{
				echo "<script>alert('Error while Profile picture uploading. Try Again.'); window.location='sign.php';</script>";
			}
		}
		else
		{
			echo "<script>alert('File is not an Image. Try Again.'); window.location='sign.php';</script>";
		}
	}

	if (isset($_POST['subLogin'])) 
	{
		$uname = $_POST['uname'];
		$pass = $_POST['pass'];

		$con=new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
		if($con->connect_error)
		{
			die($con->connect_error);			
		}
		else
		{
			$sql = "SELECT * FROM user WHERE email_id='$uname' AND password='$pass'";
			$qry = $con->query($sql);
			$row = $qry->num_rows;
			if($row > 0)
			{
				$res = $qry->fetch_assoc();
				$_SESSION['uid'] = $res['id'];
				header("location: user.php");
			}
			else
			{
				echo "<script>alert('Invalid Email or Password. Try Again.'); window.location='sign.php';</script>";
			}
		}
		$con->close();
	}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
</body>
</html>