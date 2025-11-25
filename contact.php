<?php require('DB_CONFIG/config.php'); ?>
<?php 
	if (isset($_POST['sub'])) 
	{
		$name = $_POST['name'];
		$phone = $_POST['phone'];
		$email = $_POST['email'];
		$msg = $_POST['msg'];

		$con=new MySQLI($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
		if($con->connect_error)
		{
		  die($con->connect_error);     
		}
		else
		{
			$sql = "INSERT INTO feedback(name, email, ph_no, message) VALUES ('$name', '$email', '$phone', '$msg')";
			$qry = $con->query($sql);
			$row = $con->affected_rows;
			if ($row > 0) 
			{
				echo "<script>alert('Thank You for your valuable suggestion...'); window.location='contact.php';</script>";
			}
			else
			{
				echo "<script>alert('Error!!! Please put your valuable suggestion again...'); window.location='contact.php';</script>";
			}
		}
		$con->close();
	}
 ?>

<!DOCTYPE html>
<html>
<head>
	<title>Contact us</title>
  <link rel="shortcut icon" href="slide image/logo.jpg">
		<!--CDN-->
		<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
			<!--google font-->
 			<link href="https://fonts.googleapis.com/css?family=Cinzel+Decorative" rel="stylesheet">
 			
  			<!--Internal CSS-->
  <style>
	   /* navbar-toggle-buttton*/
    .navbar-toggle .icon-bar 
	{
    	background: #fff !important;
	}
	 /* navbar-toggle-buttton-end*/
   
  
    }
  	.akash{

    	font-size: 25px;
	font-family: sans serief;
	font-weight: bold;

	color: white;
	
    }.navbar {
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
    	color: black;
    }
	  
  	.navbar-nav{
    	padding-right: 50px;
    	font-size: 20px;
    	color: white;
    }



    			body {
  font-family: Arial, Helvetica, sans-serif;
}

* {
    box-sizing: border-box;
}

/* Style inputs */
input[type=text], select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    margin-top: 6px;
    margin-bottom: 16px;
    resize: vertical;
}

input[type=submit] {
    background-color: #142170;
    color: white;
    width: 100px;
    border-radius: 5px;
    padding: 12px 20px;
    border: none;
    cursor: pointer;
}

input[type=submit]:hover {
    background-color: orangered;
    font-size: 16px;
}

/* Style the container/contact section */
.container2 {
    border-radius: 5px;
    background-color: #f2f2f2;
    padding: 10px;
    margin-bottom: 2%;
}

/* Create two columns that float next to eachother */


/* Clear floats after the columns */


/* Responsive layout - when the screen is less than 600px wide, make the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
    .column, input[type=submit] {
        width: 100%;
        margin-top: 0;
    }
}
	  /* contact */
	  .address
	  {
		  background-image: url("slide image/contactus.jpg");
		  
		  background-size: cover;
      height:500px;
		  
	  }
	  .address p
	  {
		 
		  text-align: center;
		  padding-top: 180px;
		  padding-bottom: 185px;
		  background-color:#ccc;
		  opacity: 0.7;
		  
		   font-size: 24px;
       text-shadow: 0 0 1px  #0DE2A5, 0 0 3px yellow ;
	  }
	  
	 
	
	  
	  .akash{
    	 font-family: 'Cinzel Decorative', cursive;
		font-size: 20px;
		text-transform: uppercase;
	font-weight: bold;

	color: white;
	  }
	  /* contact */
	  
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
		  
	  
	  
	  /*our-programm-dropdown*/
	  .active{
		  background-color: ;
	  
	  }
	
  </style>
</head>
<body>
<?php include('support-pages/header.php'); ?>


				

<div class="container container2">
  <div style="text-align:center">
  <br>  <h2>Contact Us</h2>
    
  </div>
  <div class="row">
   
  <div class="col-md-6 col-xs-12 ">
    
      
      	<div class="address" style="width: 100%;">
      	
      	
      	<p>Fatokgora<br>
      		Chandannnagar,Hooghly<br>
      		
			West Bengal,INDIA<br>
     		contact:9239023760
      	</p>
      		
      </div>
      
      
	  
  </div>
   
    <div class="col-md-6 col-xs-12">
      <form action="" method="post">
        <label for="fname">Name</label>
        <input type="text" id="name" name="name" placeholder="Your name.." required="required" class="form-control">
        <label for="lname">Email</label>
        <input type="email" name="email" placeholder="Your email.." required="required" class="form-control">
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" placeholder="Your phone Number.." required="required" class="form-control">
        <label for="subject">Message</label>
        <textarea id="subject" name="msg" class="form-control" placeholder="Write something.." style="height:170px; resize: none;" required></textarea>
        <input type="submit" name="sub" value="Submit">
      </form>
    </div>
  </div>
</div>


  <div class="container">
    <div class="row">
   
    <iframe class="col-xs-12 well well-md" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3144.286241634078!2d88.35986236443937!3d22.86628322789025!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f89109d79fe837%3A0xf453c06a52fd64d4!2sFatokgora%2C+Last+French+Colony%2C+Kolupukur+Panchanantala%2C+Chandannagar%2C+West+Bengal+712136!5e1!3m2!1sen!2sin!4v1537244761156" width="1000" height="400" frameborder="0" style="border:0" allowfullscreen></iframe>
    
  </div>

</div>

<?php include('support-pages/footer.php'); ?>

</body>
</html>