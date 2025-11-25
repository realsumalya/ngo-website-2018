<?php require('DB_CONFIG/config.php'); ?>
<!DOCTYPE html>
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
   .thumbnail.products {
    background: #ccc;
    padding-top: 30px;
    box-shadow: 6px 6px 0px #aba5a5;
    padding-bottom: 30px;
}
.thumbnail.products img {
    width: 80%;
    height: 300px;
}
.caption.product-name {
    width: 80%;
    background: #948876;
    margin: auto;

}
.caption.product-name h4{
     color: #fff;

}
.heading
    {
      padding: 10px;
      border-radius: 10px;
      color: #f0f8ff;
      background-color: #834243;
      text-align: center;
    }

	</style>
	</head>
	
<body>
  <div class="container-fluid">
    <?php include('support-pages/header.php'); ?>
      <div id="myCarousel" class="carousel slide" data-ride="carousel">
        <!-- Indicators -->
        <ol class="carousel-indicators">
          <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
          <li data-target="#myCarousel" data-slide-to="1"></li>
          <li data-target="#myCarousel" data-slide-to="2"></li>
        </ol>

        <!-- Wrapper for slides -->
        <div class="carousel-inner">
          <div class="item active">
            <img src="image/aggarbati.jpg" alt="Los Angeles" style="width:100%;">
          </div>

          <div class="item">
            <img src="image/bamboo.jpg" alt="Chicago" style="width:100%;">
          </div>
        
          <div class="item">
            <img src="image/handycraft iem.jpg" alt="New york" style="width:100%;">
          </div>
        </div>

        <!-- Left and right controls -->
        <a class="left carousel-control" href="#myCarousel" data-slide="prev">
          <span class="glyphicon glyphicon-chevron-left"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="right carousel-control" href="#myCarousel" data-slide="next">
          <span class="glyphicon glyphicon-chevron-right"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>


<br>
<div class="container-fluid">
	<div class="row">
	   <center>	<h2 class="heading">products</h2></center>
	</div>
</div>
<br>
<div class="">
	<div class="row">
  	<?php
  		
  		$con=new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
  		if($con->connect_error)
  		{
  			die($con->connect_error);			
  		}
  		else
  		{
  			$sql = "SELECT * FROM products WHERE status='1'";
  			$qry = $con->query($sql);
  			$row = $qry->num_rows;
  			
  			if($row == 0)
  			{
  				echo "<div style='min-height:450px'><h1 align='center'>No record found!</h1></div>";
  			}
  			else
  			{
  				while($res = $qry->fetch_assoc())
  				{
  					$id = $res['id'];
  					$enc_id = base64_encode($id);
  		?>
  			<div class="col-md-4 col-xs-12">
  			<a href="productdetails.php?pid=<?php echo $enc_id;?>">
  				<div class="thumbnail products">
  					<img src="<?php echo $res['image'];?>" >
  					<div class="caption product-name">
  						<center><h4><?php echo $res['p_name'];?></h4></center>
  					</div>
  				</div>
  			</a>
  		</div>
  		<?php
  				}
  			}
  		}
  		$con->close();
  	?>
	</div>
</div>
  
  <?php include('support-pages/footer.php'); ?>
</div>
</body>
</html>