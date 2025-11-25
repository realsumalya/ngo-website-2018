<?php session_start(); ?>
<?php require('DB_CONFIG/config.php'); ?>
<?php 
	if ($_SESSION['amt'] == "") 
	{
		header("location: products.php");
	}
 ?>
<!doctype html>
<html>
<head>
<title>Seba Foundation</title>
  <link rel="shortcut icon" href="slide image/logo.jpg">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="animate.css-master/animate.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        <!-- Start WOWSlider.com HEAD section --> <!-- add to the <head> of your page -->
  <link rel="stylesheet" type="text/css" href="engine1/style.css" />
  <script type="text/javascript" src="engine1/jquery.js"></script>
  <!-- End WOWSlider.com HEAD section -->
  <!--google font link -->
  <link href="https://fonts.googleapis.com/css?family=Raleway&amp;subset=latin-ext" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Cinzel+Decorative" rel="stylesheet">
  <!--google font link end here-->

<style>
    /* navbar-toggle-buttton*/
    .navbar-toggle .icon-bar 
  {
      background: #fff !important;
  }
   /* navbar-toggle-buttton-end*/
    .active{
      border: 1px solid white !important;
      border-radius: 10%;
      background-color: #ffccdd;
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

    
    
    .navbar-nav{
      padding-right: 40px;
      font-size: 18px;
      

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
  
    padding: 0px 17px;
    border-top: 4px solid #dddd;
    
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

	<div class="container" style="margin-top: 2%; margin-bottom: 2%; min-height: 450px;">
		<div class="row">
			<div class="col-md-2 hidden-xs"></div>
			<div class="col-md-8 col-md-12">
				<h1 align="center">Your order has been placed successfully.</h1>
				<h3 align="center">Total Payable Amount</h3>
          <h3 align="center">Rs.</h3>

				<h2 align="center"><?php echo number_format($_SESSION['amt'], 2); ?></h2>
				<?php session_unset($_SESSION['amt']); ?>
				<h4 align="center">Thank You for Purchasing from us.</h4>
				<h4 align="center">Your product will be delevered shortly.</h4>
				<h4 align="center">Kindly pay the amount at the time of delivery.</h4>
				<br>
				<center>
					<a href="products.php">
						<input type="button" class="btn btn-default" value="back">
					</a>
				</center>
			</div>
		</div>
	</div>
		
	<?php include('support-pages/footer.php'); ?>
</body>
</html>
