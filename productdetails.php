<?php session_start(); ?>
<?php require('DB_CONFIG/config.php'); ?>
<?php 
	if (isset($_POST['sub']))
	{
		$id = $_POST['id'];
		$name = $_POST['name'];
		$phone = $_POST['phone'];
		$address = $_POST['address'];
		$quantity = $_POST['quantity'];
		$price = $_POST['price'];

		$con = new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
		if($con->connect_error)
		{
			die($con->connect_error);			
		}
		else
		{
			$sql = "INSERT INTO orders (name, phone, p_id, address, quantity, price) VALUES('$name', '$phone', '$id', '$address', '$quantity', '$price')";
			$con->query($sql);
			$row = $con->affected_rows;
			if ($row > 0) 
			{
				$_SESSION['amt'] = $quantity * $price;
				header("location: confirm.php");
			}
			else
			{
				echo "<script>alert('Order not placed. Try Again...');window.location='".$_SERVER['PHP_SELF']."';</script>";
			}
		}
		$con->close();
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
    .product-price{font-size: 16px;
    	color:blue;}
	</style>
</head>

<body>
	<?php include('support-pages/header.php'); ?>
	
	<?php
		$pid = $_GET['pid'];
		$id = base64_decode($pid);
		
		$con=new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
		if($con->connect_error)
		{
			die($con->connect_error);			
		}
		else
		{
			$sql = "SELECT * FROM products WHERE id='$id'";
			$qry = $con->query($sql);
			$row = $qry->num_rows;
			
			if($row == 0)
			{
				echo "<div style='min-height:450px'><h1 align='center'>No record found!</h1></div>";
			}
			else
			{
				$res = $qry->fetch_assoc(); 
	?>

	<div class="container-fluid" style="margin-top: 2%; margin-bottom: 2%;">
		<div class="row">
			<div class="col-md-4">
				<div class="product-img">
					<center>
						<img  src="<?php echo $res['image'];?>"  class="img-responsive">
					</center>
				</div>
			</div>
			<div class="col-md-8">
				<h3 style="color:brown;padding-left: 30px;"><?php echo $res['p_name'];?></h3>
				<div class="product-detail">
				<p style="padding-left: 30px;" class="product-price"><span>price</span><i class="fa fa-rupee"></i> <?php echo number_format($res['price'], 2);?></p>
				<ul>
					
					<?php if($res['material'] != ""){ ?>
						<li>
							Material : <?php echo $res['material'];?>
						</li>
					<?php }?>
					<?php if($res['color'] != ""){ ?>
						<li>
							Color : <?php echo $res['color'];?>
						</li>
					<?php }?>
					<?php if($res['p_content'] != ""){ ?>
						<li>
							p_content : <?php echo $res['p_content'];?>
						</li>
					<?php }?>
					
					<?php if($res['fragrence'] != ""){ ?>
						<li>
							fragrence : <?php echo $res['fragrence'];?>
						</li>
					<?php }?>
					
					<?php if($res['load_capacity'] != ""){ ?>
						<li>
						load_capacity: <?php echo $res['load_capacity'];?>
						</li>
					<?php }?>
					
					<?php if($res['weight'] != ""){ ?>
						<li>
							weight : <?php echo $res['weight'];?>
						</li>
					<?php }?>
					
					<?php if($res['shape'] != ""){ ?>
						<li>
							shape : <?php echo $res['shape'];?>
						</li>
					<?php }?>
					
					<li>
					Note : <?php echo $res['description'];?>
					</li>
				</ul>
				<button  class="btn btn-success my-btn" type="button" data-toggle="modal" data-target="#myModal">buy now</button>
				</div>
			</div>
		</div>
	</div>
	<?php
			}
		}
		$con->close();	
	?>
	<?php include('support-pages/footer.php'); ?>
	
	<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Buy Now</h4>
      </div>
      	<div class="modal-body">
        	<form method="post" action="">
        		<input type="hidden" name="id" value="<?php echo $id; ?>">
        		<input type="hidden" name="price" value="<?php echo $res['price']; ?>">
        		<div class="form-group">
        			<label>Name</label>
        			<input type="text" name="name" class="form-control" required placeholder="e.g. John Doe" />
        		</div>
        		<div class="form-group">
        			<label>Phone</label>
        			<input type="text" name="phone" class="form-control" required placeholder="e.g. 8745965689" />
        		</div>
        		<div class="form-group">
        			<label>Address</label>
        			<textarea class="form-control" name="address" style="resize: none;" placeholder="Write your full address here" required></textarea>
        		</div>
        		<div class="form-group">
        			<label>Quantity</label>
        			<input type="number" name="quantity" class="form-control" min="1" required placeholder="Enter Quantity" />
        		</div>
        		<div class="form-group">
        			<input type="submit" name="sub" value="Submit" class="btn btn-success">
        		</div>
        	</form>
		</div>
    </div>

  </div>
</div>
</body>
</html>
