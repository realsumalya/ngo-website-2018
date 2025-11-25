<?php require('DB_CONFIG/config.php'); ?>
<?php session_start(); ?>
<?php 
	if (!isset($_SESSION['uid'])) 
  	{
    	header("location: sign.php");
  	}
 ?>
<!DOCTYPE html>
<html>
<head>
	<title>Akash Foundation</title>
  <link rel="shortcut icon" href="slide image/logo.jpg">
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
      border: 1px solid white !important;
      border-radius: 10%;
      background-color: #ffccdd;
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
    .navbar:hover {
      color: white;
      text-decoration: none;
      
      
      border-radius: 0;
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

	<div class="container" style="margin-top: 2%;">
		<table class="table table-hover table-responsive table-bordered table-striped">
			<thead>
				<tr style="background-color: gold;">
					<th class="text-center">Date</th>
					<th class="text-center">Card No</th>
					<th class="text-center">Card Holder</th>
					<th class="text-center">Amount</th>
				</tr>
			</thead>
			<tbody>
				<?php  
				  $sum = 0;
				  $con=new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
				  if($con->connect_error)
				  {
				    die($con->connect_error);     
				  }
				  else
				  {
				  	$sql = "SELECT * FROM donate WHERE user_id='".$_SESSION['uid']."' ORDER BY id DESC";
				  	$qry = $con->query($sql);
				  	$row = $qry->num_rows;
				  	if($row > 0)
				  	{
				  		while($res = $qry->fetch_assoc())
				  		{
				?>			
						<tr>
							<td align="center">
								<?php 
									$dt = $res['trans_date'];
									echo $dt[8].$dt[9];
									echo "/";
									echo $dt[5].$dt[6];
									echo "/";
									echo $dt[0].$dt[1].$dt[2].$dt[3];
								?>
							</td>
							<td align="center">
								<?php 
									$cno = $res['card_no'];
									echo $cno[0].$cno[1].$cno[2].$cno[3];
									echo " **** **** ";
									echo $cno[12].$cno[13].$cno[14].$cno[15];
								 ?>
							</td>
							<td><?php echo $res['user_name']; ?></td>
							<td align="right">
								<?php 
									$amt = $res['amount'];
									$sum = $sum + $amt;
									echo number_format($amt, 2);
								 ?>
							</td>
						</tr>
				<?php 
						}
				  	}
				  }
				  $con->close();
				 ?>
			</tbody>
			<tfoot>
				<tr class="danger">
					<th class="text-right" colspan="3">
						Total Donation
					</th>
					<th class="text-right">
						<?php echo number_format($sum, 2); ?>
					</th>
				</tr>
			</tfoot>
		</table>
	</div>

<?php include('support-pages/footer.php'); ?>
</body>
</html>