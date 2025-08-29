<!DOCTYPE html>
<?php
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
	<link rel="stylesheet" type="text/css" href="css/main.css"> <link href="css/bootstrap-4.3.1.css" rel="stylesheet">
	<link href="css/k.css" rel="stylesheet">
	<link href="projects/css/jquery.bxslider.css" rel="stylesheet">
	<link href="css/fontawesome.min.css" rel="stylesheet">
	<link href="css/main.css" rel="stylesheet">
  </head>
  <body>
  <header class="header">
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	 <p ><a href="index.php" class="name">ነጋድራስ</a> </p>
   <div id="form>">
	 <form method="get" action="results.php" enctype="multipart/form-data">
            <input type="text" class="search-text-area" name="user_query" placeholder="Search..">
			<button  type="submit"  name="search" class="search" value="search"> <img src='pics/searchicon.png'></button>
</form>
      </div>
	  
	  <!--shopping cart-->
	  <div id="shopping-cart">
		<span ><a href="cart.php" class="crt">My-cart<h6 class="t-items"><?php total_items();?></h6></a></span>

	  </div>
		
		<div class="container">
			 <a class="nav-icon" href="javascript:void(0);"><span></span><span></span><span></span></a> 
			 <a class="navbar-brand" href="#" id="logo"><button class="navbar-toggler" type="button" dta-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle-navigation"><img src="img/002.jpg" alt="" width="80" height="50" class="white"></button></a>
         </div>
	</nav>
 </header>

    
 
	<div style="height: 200px;"></div>
	<div class="full-nav">
		<nav class="nav2">
			
<ul id="cats">
   <?php getCats (); ?>

</ul>
			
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
		<div id="product_box">
            <?php
             //searc item set up
            if(isset($_GET['search'])){
                $search_query = $_GET['user_query'];
                 $get_pro = "select * from products where product_keywords like '%$search_query%'";
                 $run_pro = mysqli_query($con, $get_pro);
                 
            
            while($row_pro=mysqli_fetch_array($run_pro)){
                   $pro_id = $row_pro['product_id'];
                   $pro_cat = $row_pro['product_cat'];
                   $pro_brand = $row_pro['product_brand'];
                   $pro_title = $row_pro['product_title'];
                   $pro_price = $row_pro['product_price'];
                   $pro_image = $row_pro['product_image'];

            echo "
                 <div id='single_product'>
                  <img src='admin-area/product_images/$pro_image' width='180' height='180'> 
                   <h5>$pro_title</h5>
                      <p> <b> $pro_price Br </b></p>
                      <a href='details.php?pro_id=$pro_id' class='details'>details</a>
                      <a href='index.php?add_cart=$pro_id'><button class='add-cart'>Add to cart</button></a>
                 </div>       
                 ";
              
  }
             
                 
                 
                
      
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