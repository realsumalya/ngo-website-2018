<?php require('DB_CONFIG/config.php'); ?>
<?php 
  session_start();

  if (!isset($_SESSION['uid'])) 
  {
    header("location: sign.php");
  }


  $con=new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
  if($con->connect_error)
  {
    die($con->connect_error);     
  }
  else
  {
    $sql = "SELECT * FROM user WHERE id=".$_SESSION['uid'];
    $qry = $con->query($sql);
    $res = $qry->fetch_assoc();

    $name = $res['name'];
    $dob = $res['dob'];
    $phone = $res['ph_no'];
    $email = $res['email_id'];
    $profile_pic = $res['photo'];
  }
  $con->close();
 ?>

<!DOCTYPE html>
<html>
<head>
	<title>User Account</title>
  <link rel="shortcut icon" href="slide image/logo.jpg">
	<meta charset="utf-8">
	<!--CDN LINKS -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  
  <!--Internal Css-->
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
    

    /* our-aim */
    h2.our-aim {
    padding: 10px;
    border-radius: 10px;
    color: #f0f8ff;
}
    /* our-aim-end*/

  	a{color:white;
	text-decoration:none;}
	
  	.p{
  		font-size: 20px;
  		font-family: verdana;

  	}
  	.col-md-6{
  		margin-top: 50px;
  	}
  	.vt{
  		margin-top: 100px;
  	}
  	.vs{
  		background-color: #bcbdc4;
  		padding: 20px;
  	}
  </style>
</head>
<body>
<?php include('support-pages/header.php'); ?>
<div class="container">
   	<div class="jumbotorn" style="margin-bottom: 2%;">
   		<div class="row">
   			<div class="col-md-3 col-xs-12">
   			</div>
   			<div class="col-md-6 col-xs-12 vs">
   				
   				
   				<center>
                  <h3>Welcome User</h3><br>
   				<img src="<?php echo $profile_pic; ?>" style="width: 300px; height: 250px;"  class="img-responsive"><br>
   				<a href="transaction-record.php">
            <button type="button" class="btn btn-primary btn-md">Transaction Record</button>   
          </a> 
          <a href="donation.php">
            <button type="button" class="btn btn-primary btn-md g">New Transaction</button>
          </a>
          <br><p class="p">Name:- <?php echo $name; ?><br>
   				Date Of Birth:- <?php echo $dob; ?><br>
   				Contact No- <?php echo $phone; ?><br>
   				Email-Id:- <?php echo $email; ?><br>
   				</p>
   				<a href="logout.php" style="text-decoration: none;">
            <input type="button" id="logout" value="Logout" class="btn btn-warning">
   				</a>
          </center>
   			</div>
   			<div class="col-md-3 col-xs-12 vt"></div>
   		</div>
   	</div>
   </div>
   
<?php include('support-pages/footer.php'); ?>
</body>
</html>