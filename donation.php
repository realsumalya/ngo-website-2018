<?php require('DB_CONFIG/config.php'); ?>
<?php 
	session_start();

	if (!isset($_SESSION['uid'])) 
  	{
    	header("location: sign.php");
  	}

	if(isset($_POST['sub'])) 
	{
		$user_id = $_SESSION['uid'];
		$amt = $_POST['amt'];
		$card = $_POST['cno'];
		$cholder = $_POST['cholder'];
		$cvv = $_POST['cvv'];
		$dt = date("Y-m-d");

		$con=new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
		if($con->connect_error)
		{
		  die($con->connect_error);     
		}
		else
		{
			$sql = "INSERT INTO donate (user_name, user_id, amount, card_no, cvv, trans_date) VALUES ('$cholder', '$user_id', '$amt', '$card', '$cvv', '$dt')";
			$qry = $con->query($sql);
			$row = $con->affected_rows;
			if ($row > 0) 
			{
				echo "<script>alert('Thank You for donating us...'); window.location='user.php';</script>";
			}
			else
			{
				echo "<script>alert('Error!!! Please try again'); window.location='donation.php';</script>";
			}
		}
		$con->close();
	}

 ?>
<!DOCTYPE html>
<html>
<head>
	<title>Seba Foundation</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  	<style>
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
      color: white;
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
    a{
      color: white;
    }

    .akash{

       font-family: 'Cinzel Decorative', cursive;
    font-size: 20px;
    text-transform: uppercase;
  font-weight: bold;

  color: white;
    }
    .navbar-nav{
      padding-right: 50px;
      font-size: 20px;
      color: white;
    }
    .header1{
      background-color: blue;
      height: 80px;
      color: white;
      padding:10px;
      font-size: 30px;
    }
    .text2{
      color: white;
      text-decoration: none;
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
 }
   .Programme-dropdown {
    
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
    
    
  </style>
</head>
<body>
<?php include('support-pages/header.php'); ?>


	<form method="post" action="">
		<div class="container" style="padding-top: 4%;">
			<div class="row">
					<div class="col-md-5 col-xs-5">
						<ul class="list-group">
							<li class="list-group-item active">
								<h3>Beneficiary Name</h3> 
							</li>
							<li class="list-group-item">
								<h4>Seba Foundation</h4>
							</li>
							<li class="list-group-item active">
								<h3>Donation Amount</h3> 
							</li>
							<li class="list-group-item">
								<h4>
									<input type="Number" name="amt" class="form-control" min="1000" required placeholder="Donation Amount">
								</h4>
							</li>
						</ul>
					</div>
					<div class="col-md-7 col-xs-7">
						<div class="form-group">
							<label>Card Number</label>
							<input type="text" maxlength="16" minlength="16" name="cno" class="form-control" required>
						</div>
						<div class="form-group">
							<label>Card Holder Name</label>
							<input type="text" name="cholder" class="form-control" required style="text-transform: capitalize;">
						</div>
						<div class="container-fluid" style="padding: 0;">
							<div class="row">
								<div class="col-md-5 col-xs-5">
									<div class="form-group">
										<label>Card Expiry</label>
										<div class="container-fluid" style="padding: 0;">
											<div class="row">
												<div class="col-md-5 col-xs-5">
													<select name="mon" class="form-control" required>
														<option value="">MM</option>
														<option value="01">01</option>
														<option value="02">02</option>
														<option value="03">03</option>
														<option value="04">04</option>
														<option value="05">05</option>
														<option value="06">06</option>
														<option value="07">07</option>
														<option value="08">08</option>
														<option value="09">09</option>
														<option value="10">10</option>
														<option value="11">11</option>
														<option value="12">12</option>
													</select>						
												</div>
												<div class="col-md-6 col-xs-6">
													<select class="form-control" name="yrs" required>
														<option value="">YYYY</option>
														<?php 

															for ($i=date("Y"); $i <= date("Y")+30 ; $i++) 
															{ 
														?>
																<option value="<?php echo $i; ?>">
																	<?php echo $i; ?>
																</option>
														<?php
															}

														 ?>
													</select>
												</div>
											</div>
										</div>
									</div>
									<div class="form-group">
										<label>CVV Code</label>
										<input type="text" minlength="3" maxlength="3" name="cvv" class="form-control" placeholder="CVV Code" required>
									</div>
									<div class="form-group">
										<button type="submit" name="sub" class="btn btn-primary">
											<strong>Pay Now</strong>
										</button>
										<a href="user.php">	
											<button type="button" class="btn btn-danger">
												<strong>Back</strong>
											</button>
										</a>
									</div>
								</div>
								<div class="col-md-7 col-xs-7" style="border-left:2px solid #ccc;">
									<img src="images/cvv.jpg" class="img-responsive" alt="">
									<h5 align="center"><strong>Find CVV Code</strong></h5>
								</div>							
							</div>						
						</div>					
					</div>
			</div>
		</div>
	</form>
</body>
</html>