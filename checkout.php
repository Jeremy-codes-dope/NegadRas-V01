<!DOCTYPE html>
<?php
session_start();
include("functions/functions.php");
?>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NegadRas</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap-4.3.1.css">
	<link rel="stylesheet" href="css/k.css">
	<link rel="stylesheet" href="projects/css/jquery.bxslider.css">
	<link rel="stylesheet" href="css/fontawesome.min.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
  </head>
  <body>
  <header class="header">
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	 <p ><a href="index.php" class="name">ነጋድራስ</a> </p>

	 <div id="form>">
	 
      </div>
	<!--shopping cart-->
	  <div id="shopping-cart">
		<span ><a href="cart.php" class="crt">My-cart<h6 class="t-items"><?php total_items();?></h6></a></span>
		</header>
	  </div>
		
		 
	 </nav>


    
 
	<div style="height: 200px;"></div>
	<div class="full-nav">
		<nav class="nav2">
			

			
		</nav>
		<ul class="social-icons list-inline">
			<li><a href=""><i class="fa fa-facebook"><img src="pics/facebook.png" heigth="45px" width="45px" border-radius="100px"></i></a></li>
			<li><a href=""><i class="fa fa-twitter"><img src="pics/twitter.png" heigth="45px" width="45px" border-radius="100px"></i></a></li>
			<li><a href=""><i class="fa fa-instagram"><img src="pics/instagram.png" heigth="45px" width="45px" border-radius="100px"></i></a></li>
			
			
			
		</ul>
		<div class="corner-circle">
			<a href="javascript:void(0);" class="nav-close"><span></span><span></span></a>
		</div>
	</div>
	
	  
	<!--content area-->
	
	<div class="m-content" id="content-area">
		<?php cart(); ?>
		
		

		<div id="product_box">
		<?php

if(!isset($_SESSION['customer_email'])){

 include("register/customer_login.php");
}
else{

 
    include("payment.php");
}


?>
              
		</div>
	</div>
    



	
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap-4.3.1.js"></script>
	<script src="projects/js/k2.js"></script>
  </body>
</html>