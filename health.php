<!DOCTYPE html>
<html>
<head>
  <title>Health Page</title>
  <link rel="shortcut icon" href="slide image/logo.jpg">
  <meta charset="utf-8">
  <!--CDN LINKS -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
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
   
      .post{
  
  height: 200px;
  position: relative;
  cursor: pointer;
  margin-bottom: 15px;
}
.post:hover .post-s{
  width:93.1%;
}
.post img {
  display: block;
  width: 350px;
  height: 200px;
}
.post-s{
  width: 0px;
  height: 200px;
  background: rgba(103, 58, 183, 0.71);
  position: absolute;
  top: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  transition: 0.7s ease;
}
.post-s h2{
  color: white;
  font-size: 20px;
  border: 6px solid white;
  padding: 10px 30px;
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
    a{
      color: black;
    }
    
    
    
    .navbar-nav{
      padding-right: 50px;
      font-size: 20px;
      color: white;
    }
	
    /* Add a gray background color and some padding to the footer */

    .intro{
      margin-top: 50px;
      text-align: justify;
    }
    .intro p{font-size: 22px;
      text-align: justify; 
      font-family: 'Raleway', sans-serif;}
    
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
	
</style>
</head>
<body>
  
<?php include('support-pages/header.php'); ?>

  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12 col-xs-12">
 <center>
          
       <h1 style="font-family: 'Cinzel Decorative', cursive;font-size: 20px">  Health Programme</h1>

       </center>


      </div>
    </div>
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
        <img src="slide image/health1 copy y.jpg" alt="health1" style="width:100%;">
      </div>

      <div class="item">
        <img src="slide image/health3 copy y.jpg" alt="health2" style="width:100%;">
      </div>
    
      <div class="item">
        <img src="slide image/health2 copy y.jpg" alt="health3" style="width:100%;">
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
</div>
<!--Body starts-->


    <br>
        <div class="container">
            <div class="row ">
              <br>
              <div class="col-md-12 col-xs-12 intro">
                          <p style="font-size: 22px;  font-family: 'Raleway', sans-serif;">“He who has health has hope; and he who has hope has everything” – Arabic proverb

India has made rapid strides in the health sector since independence. However, various eye opening data from NFHS clearly indicate that access to healthcare still remains a challenge.

While the health statistics of rural India continue to be poor, the health status and access to health for the poor in urban slum dwellers has surfaced to be equally deplorable and have less than 4% of government primary healthcare facilities.

Urban slum dwellers suffer from adverse health conditions owing to mainly two reasons –first the lack of education and thus lack of awareness; and second the unwillingness to lose a day’s wage in order to reach the nearest medical facility. Healthcare for underprivileged, which is a desperate need, thus remains unaddressed.

The need of the hour is thus a two pronged approach – first to bring quality healthcare services to doorsteps of the needy and second to promote healthcare awareness and contemporary healthcare seeking behavior among the underprivileged.</p>

              </div>

                
              <div class="col-md-4 col-xs-12 post">
                <img src="slide image/old.jpg" style="width: 100%; height: 200px;cursor: pointer;position: relative"/>
                
                <div class="post-s">
    <h2>
Health checkup camp in Barabazar</h2>
</div>
              </div>
              
               <div class="col-md-4 col-xs-12 post ">
               
               <img src="slide image/kid.jpg" style="width: 100%; height: 200px;cursor: pointer;position: relative"/>
             
                <div class="post-s">
    <h2>
Health checkup camp in school</h2>
</div>
              </div>
              
              
               <div class="col-md-4 col-xs-12 post">
               <img src="slide image/oldmans.jpg" style="width: 100%; height: 200px;cursor: pointer;position: relative"/>
               
                <div class="post-s">
    <h2>
Health checkup camp in brick making factory</h2>
</div>
              </div>  




            </div>
          </div>
  



<!--Body ends-->

<?php include('support-pages/footer.php'); ?>
</body>
</html>
