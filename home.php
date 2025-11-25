<?php require('DB_CONFIG/config.php'); ?>
<!DOCTYPE html>
<html lang="en">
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
    
    .heading {
    text-align: center;
    background: #834243;
    padding: 10px;
    color: #f0f8ff;
    border-radius: 10px;
}
    .nav>li{
      text-align: center;

    }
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
    
    
    /* Add a gray background color and some padding to the footer */
   
   .footer-section h2 
   {
    text-align: center;
    color: #fbb54d;
    text-transform: capitalize;
  }
    
   .footer-section p 
    {
    color: wheat;
    text-align: center;
    }
    .in-touch img 
    {
        margin-bottom: 10px;
  }
    
    
    .msg-area
    {
      width:100%;
      resize: none;
    }
    
    .footer-bottom {

    color: white;
    padding: 25px 0;
    text-align: center;
    border-top: 2px dotted azure;
    margin-top: 10px;

}

.news ul{list-style:none;}
.news ul li {

    margin-bottom: 30px;

}
.news ul li p {
    text-align: inherit;
    margin-top: -42px;
    margin-left: 60px;
}


    /*img-hover-zoom-start*/
    .im {
    
    transition: transform .2s linear;
    width: 100%;
      position: relative;
    
}

.im:hover {   position: absolute;
  width: 300px;
  height: 300px
    -ms-transform: scale(1.5); /* IE 9 */
    -webkit-transform: scale(1.5); /* Safari 3-8 */
    transform: scale(1.5); 
    z-index: 4;
    }
    /*img-hover-zoom-end*/
    
    /*top-start*/
    
    #scroll {
    position:fixed;
    right:10px;
    bottom:10px;
    cursor:pointer;
    width:50px;
    height:50px;
    background-color:#3498db;
 
    display:none;
    -webkit-border-radius:60px;
    -moz-border-radius:60px;
    border-radius:60px
}
#scroll span {
    position:absolute;
    top:50%;
    left:50%;
    margin-left:-8px;
    margin-top:-12px;
    height:0;
    width:0;
    border:8px solid transparent;
    border-bottom-color:#ffffff;
}
#scroll:hover {
    background-color:#e74c3c;
    }
    
   /*top-start-end*/
    
    /* our-aim */
    h2.our-aim {
    padding: 10px;
    border-radius: 10px;
    color: #f0f8ff;
}
    /* our-aim-end*/
    
    /*preloader-start*/
    
   .pre{ 
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background-color:#000;
            z-index: 100000;
} 

    .rin{position: absolute;
      top:50%;
      left: 50%;
      transform: translate(-50%,-50%);
      width: 150px;
      height: 150px;
      background:black;
      border: 3px solid #3c3c3c;
      border-radius: 50%;
      text-align: center;
      line-height: 150px;
      font-family: sans-serif;
      font-size: 24px;
      color:#fff000;
      letter-spacing: 4px;
      text-shadow: 0 0 10px #fff000;
      box-shadow: 0 0 10px rgba(0,0,0.5 ); 
z-index: 10000;
    }


.rin:before{  content: '';
position: absolute;
top:-3px;
left: -3px;
width: 100%;
height: 100%;
border:3px solid transparent; 
border-top: 4px solid #fff000;
border-right:4px solid #fff000; 
border-radius: 50%;
animation: animateCircle 2s linear infinite;



}
.spn{
  position: absolute;
  display: block;
  top:calc(50% - 2px);
  left: 50%;
  width: 50%;
  height: 4px;
  background: transparent;
  transform-origin: left;
   animation: animate 2s linear infinite;

}

.spn:before{content: '';
position: absolute;
height: 16px;
width: 16px;
border-radius: 50%;
background: #fff000;
top: -8px;
right: -8px;
box-shadow: 0 0 20px #fff000;


}
@keyframes animateCircle{

  0%{
    transform: rotate(0deg);
  }
  100%{transform: rotate(360deg);

  }


  }

@keyframes animate{

  0%{
    transform: rotate(45deg);
  }
  100%{transform: rotate(405deg);

  }


  }
    /*preloader-start-end*/
    
  </style>
  <script>
  $(document).ready(function(){ 
    $(window).scroll(function(){ 
        if ($(this).scrollTop() > 10) { 
            $('#scroll').fadeIn(); 
        } else { 
            $('#scroll').fadeOut(); 
        } 
    }); 
    $('#scroll').click(function(){ 
        $("html, body").animate({ scrollTop: 0 }, 400); 
        return false; 
    }); 
});
  </script>
  <script>
 $(window).on('load', function(){
  setTimeout(removeLoader, 2000); //wait for page load PLUS two seconds.
});
function removeLoader(){
    $( ".pre" ).fadeOut(500, function() {
      // fadeOut complete. Remove the loading div
      $( ".pre" ).remove(); //makes page more lightweight 
  });  
}
  </script>
</head>
<body>


<div class="container-fluid">
  <?php include('support-pages/header.php'); ?>
</div>
<audio autoplay preload="auto">
    <source src="we.mp3" type="audio/mpeg"> 
</audio>

<!-- start banner Area -->
        <!-- Start WOWSlider.com BODY section --> <!-- add to the <body> of your page -->
  <div class="container-fluid">
        <div id="wowslider-container1">
  <div class="ws_images"><ul>
    <li><img src="data1/images/4903553317_f684469702_b.jpg" alt="4903553317_f684469702_b" title="4903553317_f684469702_b" id="wows1_0"/></li>
    <li><img src="data1/images/ngoregistrationinindia1.jpg" alt="ngo-registration-in-India1" title="ngo-registration-in-India1" id="wows1_1"/></li>
    <li><img src="data1/images/pix2_53a6a563503de.jpg" alt="pix2_53a6a563503de" title="pix2_53a6a563503de" id="wows1_2"/></li>
    <li><a href="http://wowslider.net"><img src="data1/images/pix3.jpg" alt="html5 slideshow" title="pix3" id="wows1_3"/></a></li>
    <li><img src="data1/images/slide3.jpg" alt="slide3" title="slide3" id="wows1_4"/></li>
  </ul></div>
  <div class="ws_bullets"><div>
    <a href="#" title="4903553317_f684469702_b"><span><img src="data1/tooltips/4903553317_f684469702_b.jpg" alt="4903553317_f684469702_b"/>1</span></a>
    <a href="#" title="ngo-registration-in-India1"><span><img src="data1/tooltips/ngoregistrationinindia1.jpg" alt="ngo-registration-in-India1"/>2</span></a>
    <a href="#" title="pix2_53a6a563503de"><span><img src="data1/tooltips/pix2_53a6a563503de.jpg" alt="pix2_53a6a563503de"/>3</span></a>
    <a href="#" title="pix3"><span><img src="data1/tooltips/pix3.jpg" alt="pix3"/>4</span></a>
    <a href="#" title="slide3"><span><img src="data1/tooltips/slide3.jpg" alt="slide3"/>5</span></a>
  </div></div><div class="ws_script" style="position:absolute;left:-99%"><a href="http://wowslider.net">css image gallery</a> by WOWSlider.com v8.8</div>
  <div class="ws_shadow"></div>
  </div>
  </div>  
  <script type="text/javascript" src="engine1/wowslider.js"></script>
  <script type="text/javascript" src="engine1/script.js"></script>
  <!-- End WOWSlider.com BODY section -->

      <!-- End banner Area -->

  <hr>
<div class="container-fluid">
    <div class="row wow fadeInUp">
      <div class="container-fluid">
          <h3 class="heading">OUR AIM</h3><br>
      </div>
   <div class="col-md-12 col-xs-12 wow slideInUp">
       <center><p style="font-size: 24px;  font-family: 'Raleway', sans-serif;">
        Holistic care and development and protection of human rights of severely underprivileged children/persons in India.
The three approaches we take as an organization are: 
<ul style="list-style-type: none;">
<li style="font-size: 18px" >Food distribution</li>
  <li style="font-size: 18px">Education</li>
  <li style="font-size: 18px">Health care</li>
          </ul>

          
        </p>
        </center>
      
      
      </div>
      
      
    </div>
 <div class="container-fluid">
          <div class="row wow fadeInUpBig">
            <div class="">    
                <h3 class="heading">OUR PROGRAMME</h3>
            </div>
          </div>    
      <div class="col-md-4 col-xs-12 ">
        <div class="thumbnail">
        
 <a href="FOOD.php" target="_blank">
        <img src="slide image/slide 1.jpg" class="img-responsive im" style="width:100%">
        <div class="caption">
      <center><h4>Food Distribution</h4></center>
        </div>
      </a>
      
      </div>
      </div>
      <div class="col-md-4 col-xs-12 ">
        <div class="thumbnail">
          <a href="education.php" target="_blank">
            <img src="slide image/slide3.jpg" class="img-responsive im" style="width:100%">
            <div class="caption">
              <center><h4>Education</h4></center>
            </div>
          </a>
        </div>
        </div>
        <div class="col-md-4 col-xs-12 ">
        <div class="thumbnail">
          <a href="health.php" target="_blank">
        <img src="slide image/slide4.jpg" class="img-responsive im" style="width:100%">
        <div class="caption">
      <center><h4>Health Care</h4></center>
        </div>
      </a>
        </div>
        </div>
    </div>
</div>
<div class="container-fluid">
<div class="container-fluid">
  <div class="row">
    <h3 class="heading">HOW CAN YOU HELP</h3>
  </div>
                  
                    <!--How can you help starts-->

  <div class="col-md-1 col-xs-12"></div>
        <div class="col-md-5 col-xs-12">
            <div class="thumbnail">
              <a href="sign.php" target="_blank">
              <img src="slide image/donate.jpg" class="img-responsive" style="width:100%">
              <div class="caption">
                <center><h4><a class="text" href="sign.php">Donate to support us</a></h4></center>
              </div>
              </a>
            </div>
        </div>
        <div class="col-md-5 col-xs-12">
          <div class="thumbnail">
            <a href="contact.php" target="_blank">
              <img src="slide image/vh.jpg" class="img-responsive" style="width:100%">
              <div class="caption">
                <center>
                  <h4>
                    <a  class="text" href="contact.php">Join us</a>
                  </h4>
                </center>
              </div>
            </a>
          </div>
        </div>
        <div class="col-md-1 col-xs-12"></div>
      
        <!--How can you help ends-->
        <a href="#" id="scroll" style="display: none;"><span></span></a>
        <div class="pre">
          <div class="rin">  LOADING 
            <span class="spn"></span>
          </div>
        </div>
</div>

  <?php include('support-pages/footer.php'); ?>
</div>
 <script src="js/wow.js"></script>
              <script>
              new WOW().init();
              </script>
</body>
</html>
