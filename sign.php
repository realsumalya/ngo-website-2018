<?php require('DB_CONFIG/config.php'); ?>
<?php
	session_start();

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
<title>Seba Foundation</title>
<link rel="shortcut icon" href="slide image/logo.jpg">
<!-- Latest compiled and minified CSS -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="CSS/style.css">
	<link href="https://fonts.googleapis.com/css?family=Cinzel+Decorative:400,700,900" rel="stylesheet">
	<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

	<!-- jQuery library -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

	<!-- Latest compiled JavaScript -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<style>
	body{
		background: url("slide image/donation.jpg") center  fixed;
		background-repeat: no-repeat;
		background-size: cover;
		background-position: fixed;
	}
	.total-form{
        margin-top: 10px;
         margin-bottom: 20px;
		padding: 30px;
		background:rgba(0,0,0,0.5);
		border-radius: 10px;
	
	}
	.write1,.write3{
		float: left;
		display: inline;
		}
	.write2.write4 {
		float: right;
		display: inline;
		

	}
	.write2 a{
		color: orange;
		text-decoration: none;
	}
	.write4 a{
		color: dodgerblue;
		text-decoration: none;
	}

		.signup{display: none;}
	
		
	.back-home 
	{
		text-align: right;
		margin-top: -20px;
		
	}
	.back-home a
	{
		color: white;
		text-decoration: none;
		text-transform: capitalize;
	}
		 /* navbar-toggle-buttton*/
    .navbar-toggle .icon-bar 
	{
    	background: #fff !important;
	}
	 /* navbar-toggle-buttton-end*/
    .active{
    	background-color: #ccc;

    }
		.navbar {
    
    	text-decoration: none;
    	background-color: #754C24;
      margin-bottom: 0;

      border-radius: 0;
    }
    .navbar-right a:hover {
     	
     	 color: white;
      text-decoration: none;
      background-color: #754C24 !important;
      cursor: pointer;
      
    }
    .navbar a{
      color: #ccc;
    }


    a{
    	color: black;
    }

 
    .navbar-nav{
    	font-size: 20px;
    	color: white;
    	padding-right: 40px;
    }
   .navbar-nav:hover{
      background-color: transparent;
    }
   
    /*our-programm-dropdown*/
	.Programme-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    z-index: 100;
    background: #754c24;
    width: 200px;
    list-style: none;
    margin: 0;
    padding: 0px 17px;
    border-top: 4px solid #dddd;
    transition: 2s;
  
    display: none;
	}
	  .Programme-link a:hover 
	  {
		  
		  text-decoration: none;
		  
	  }
	    .Programme-link:hover .Programme-dropdown
	  {
		  display: block;
		  
	  }
	   .Programme-dropdown a:hover{color: gold;}
	  
	  /*our-programm-dropdown*/
	  
	.passStrength
	{
		color: red;
		font-weight: bold;
		position: absolute;
		z-index: 101;
		left: 75%;
		top: 400px;
		border: 1px solid #ccc;
		padding: 50px;
		padding-left: 40px;
		border-radius: 15px;
		background-color: #ddd;
		box-shadow: 5px 5px 5px #666;
		display: none;
	}
	.passStrength h4
	{
		margin-left: -20px; 
		color: blue; 
		text-decoration: underline;
	}
	.error
	{
		color: red;
		font-weight: bold;
		padding-bottom: 2%;
		margin-top: -20px;
	}
	.notMatch
	{
		background: url('images/cross.png') no-repeat;
		background-size: contain; 
		background-position: right;
	}
	.match
	{
		background: url('images/ok.png') no-repeat; 
		background-size: contain;
		background-position: right;
	}

</style>
<script>
	$(document).ready(function(){
		
	$('.write4 a').click(function(){
		$(".signup").show();
		$(".login").hide();
		
	});
	$('.write2 a').click(function(){
		$(".signup").hide();
		$(".login").show();
		
	});		
		
 });
	
</script>
	
	<script type="text/javascript">
	function checkPass(pas)
	{
		var reg1 = /[A-Z]/;
		var reg2 = /[a-z]/;
		var reg3 = /[0-9]/;
		var reg4 = /[@,!,#,$,%,&,^,*,?,<,>,_]/;

		var cn = 0, sn = 0, spn = 0, nn = 0, lenn = 0;

		var c = document.getElementById('capital');
		var s = document.getElementById('small');
		var sp = document.getElementById('special');
		var n = document.getElementById('number');
		var len = document.getElementById('charLen');
		var passDiv = document.getElementById('passStr');

		if (pas.length > 0) 
			passDiv.style.display = "block";
		else
		{
			passDiv.style.display = "none";
			document.getElementById('pasVal').innerHTML = "0";
		}


		if (pas.length >= 8) 
		{	
			len.style.color = "green";
			lenn = 1;
		}
		else
		{
			len.style.color = "red";
			lenn = 0;
		}

		if (reg1.test(pas)) 
		{
			c.style.color = "green";
			cn = 1;
		}
 		else
 		{
 			c.style.color = "red";
 			cn = 0;
 		}

		if (reg2.test(pas)) 
		{
			s.style.color = "green";
			sn = 1;
		}
 		else
 		{
 			s.style.color = "red";
 			sn = 0;
 		}

		if (reg3.test(pas)) 
		{
			n.style.color = "green";
			nn = 1;
		}
 		else
 		{
 			n.style.color = "red";
 			nn = 0;
 		}

		if (reg4.test(pas)) 
		{
			sp.style.color = "green";
			spn = 1;
		}
 		else
 		{
 			sp.style.color = "red";
 			spn = 0;
 		}

 		var total = spn + nn + sn + cn + lenn;
 		if (total == 5) 
 		{
 			passDiv.style.display = "none";
			document.getElementById('pass').classList.add('match');
			document.getElementById('pass').classList.remove('notMatch');
 		}
 		else
 		{
 			passDiv.style.display = "block";
 			document.getElementById('pass').classList.remove('match');
 			document.getElementById('pass').classList.add('notMatch');
 		}
		document.getElementById('pasVal').innerHTML = total;
		checkForm();
	}

	function conPass(cp1) 
	{
		var pass1 = document.getElementById('pass').value;
		if (pass1 == cp1) 
		{
			document.getElementById('cpass').classList.add('match');
			document.getElementById('cpass').classList.remove('notMatch');
			document.getElementById('conpassVal').innerHTML = "1";
		}
		else
		{
			document.getElementById('cpass').classList.remove('match');
 			document.getElementById('cpass').classList.add('notMatch');
			document.getElementById('conpassVal').innerHTML = "0"; 			
		}
		checkForm();
	}

	function checkName(nm)
	{
		var reg = /[0-9]/;
		if (reg.test(nm)) 
		{
			document.getElementById('errname').innerHTML = "Name should not Contain Number";
		}
		else
		{
			document.getElementById('errname').innerHTML = "";
		}
		checkForm();
	}

	function checkEmail(em)
	{
		var regex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

		if (regex.test(em)) 
		{
			document.getElementById('erremail').innerHTML = "";
		}
		else
		{
			document.getElementById('erremail').innerHTML = "Enter a Valid Email";
		}
		checkForm();
	}

	function checkPhone(ph)
	{
		if (!isNaN(ph)) 
		{
			if (ph.length != 10) 
			{
				document.getElementById('errphone').innerHTML = "Enter a Valid Phone Number";
			}
			else
			{
				if (ph[0] == 9 || ph[0] == 8 || ph[0] == 7 || ph[0] == 6) 
				{
					document.getElementById('errphone').innerHTML = "";
				}
				else
				{
					document.getElementById('errphone').innerHTML = "Enter a Valid Phone Number";
				}
			}
		}
		else
		{
			document.getElementById('errphone').innerHTML = "Enter a Valid Phone Number";
		}
		checkForm();
	}

	function checkForm()
	{
		var pasVal = document.getElementById('pasVal').innerHTML;
		var nameVal = document.getElementById('errname').innerHTML;
		var emailVal = document.getElementById('erremail').innerHTML;
		var cpassVal = document.getElementById('conpassVal').innerHTML;


		if (pasVal == 5 && nameVal == "" && emailVal == "" && cpassVal == 1) 
		{
			document.getElementById('btnSignup').disabled = false;

		}
		else
		{
			document.getElementById('btnSignup').disabled = true;
		}
	}
</script>

</head>

<body>
<!--navbar-->
<?php include('support-pages/header.php'); ?>



<div class="passStrength" id="passStr">
				<h4>Password Must Have</h4>
				<ul>
					<li id="capital">Capital Letter</li>
					<li id="small">Small Letter</li>
					<li id="special">Special Charecter</li>
					<li id="number">Number</li>
					<li id="charLen">Minimum 8 Character</li>
				</ul>
			</div>
<!--navbar ends-->
<div class="container ">
	<div class="signup">	
			<div class="col-md-3 col-xs-12"></div>

		<div class="col-md-6 col-xs-12 total-form">
			<div style="margin-top: 10px; background-color:transparent;padding: 40px ; color: white; border-radius: 20px;">
					<center><h2>New User </h2>
						<h4>Sign in to donate</h4></center>
					<form method="post" action="" enctype="multipart/form-data">
						<div class="form-group">
							<strong>Full Name</strong>
							<input type="text" name="name" class="form-control" placeholder="Enter Full  Name" required onblur="checkName(this.value)">
							
						</div>
						<div id="errname" class="error"></div>
						<div class="form-group">
							<strong>Email</strong>
							<input type="email" name="email" class="form-control" placeholder="Enter Your Email" required onblur="checkEmail(this.value)">
							
						</div>
						<div id="erremail" class="error"></div>
						<div class="form-group">
							<strong>Phone</strong>
							<input type="text" name="phone" class="form-control" placeholder="Enter your Mobile Number" required onblur="checkPhone(this.value)">
							
						</div>
						<div id="errphone" class="error"></div>
						<div class="form-group">
							<strong>Create Password</strong>
							<input type="password" name="pwd" class="form-control" id="pass" placeholder="Create A Password" required onkeyup="checkPass(this.value)">
						</div>		
						<div id="pasVal" style="display: none;"></div>
						<div class="form-group">
							<strong>Confirm Password</strong>
							<input type="password" name="cpwd" class="form-control" placeholder="Confirm Password" required onkeyup="conPass(this.value)" id="cpass">
						</div>	
						<div id="conpassVal" style="display: none;"></div>
						<div class="form-group">
							<strong>Date Of Birth</strong>
							<input type="date" name="dob" class="form-control" required>
						</div>
						<div class="form-group">
							<strong>Address</strong>
							<input type="text" name="address" class="form-control" required placeholder="Enter Your Address">
						</div>
						<div class="form-group">
							<strong>Upload your Image</strong>
							<input type="file" name="ftu" id="ftu" accept="image/*" required>
						</div>
						<button type="submit" name="subReg" class="btn btn-primary form-control">Sign up</button>
					</form>
					<div >
						<div class="write1">Already Registered?</div>
						<div class="write2">Proceed to  <a href="#">login</a></div>
						<p class="back-home"><a href="index.php">back to home</a></p>
					</div>
			</div>
	</div>
	</div>
<!--log in start-->					
<div class="login" onsubmit="return myform()">		
		<div class="col-md-3 col-xs-12"></div>
		
		<div class="col-md-6 col-xs-12 total-form">
			<div  style="margin-top: 10px; background-color:transparent; color:white;padding: 40px ; border-radius: 20px;">
					<center><h2> Your support is very much needed</h2>
						<h4>Login to donate</h4></center>
					<form method="post" action="">
						<div class="form-group"><strong>Email</strong>
							<input type="text" name="uname" class="form-control" placeholder="i.e. xyz@example.com" id="emailcheck" >
						</div>
						<div class="form-group">
							<strong>Password</strong>
							<input type="password" name="pass" class="form-control" placeholder="***************" id="pass">
						</div>		
						<button type="submit" name="subLogin" id="btnSignup" class="btn btn-success form-control" >Login</button>
						<div >
						<div class="write3">Not Registered?</div>
						<div class="write4">  <a href="#">sign up</a></div>
						<p class="back-home"><a href="index.php">back to home </a></p>
					</div>
					</form>
		</div>
	</div>			
	</div>		
		</div>


</body>
</html>
