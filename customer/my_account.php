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
	 <p ><a href="../index.php" class="name">ነጋድራስ</a> </p>

	 
	<!--shopping cart-->
	  <div id="shopping-cart">
		<span ><a href="../cart.php" class="crt">My-cart<h6 class="t-items"><?php total_items();?></h6></a></span>
		<?php

		if(!isset($_SESSION['customer_email'])){

			echo "<a href='../checkout.php' class='login'>Login</a>";
		}
		else{

			echo "<a href='logout.php'  class='logout'>Logout</a>";

		}
       ?>
		</header>
	  </div>
		
		 
	</nav>



    
 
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
		<?php cart(); ?>
        

		<div id="product_box">
      <!--fetching customer's info to thier account site-->
        <?php
       $user = $_SESSION['customer_email'];
       $get_img = "select * from customers where customer_email='$user'";
       $run_img = mysqli_query($con, $get_img);
       $row_img = mysqli_fetch_array($run_img);
       $c_image = $row_img['customer_image'];
       $c_name =$row_img{'customer_name'};


       echo"<img src='customer_images/$c_image'class='acc-img'>";
      




        

        ?>

       


        <div class="acc-btn">
    <ul>
        <span><a href="my_account.php?my_orders">Orders</a></span>
        <span><a href="my_account.php?edit_account">Edit Account</a></span>
        <span><a href="my_account.php?delete_account">Delete Account</a></span>
        
    </ul>
        </div>
       <?php
         if(!isset($_GET['my_orders'])){
            if(!isset($_GET['edit_account'])){
                if(!isset($_GET['change_pass'])){
                    if(!isset($_GET['delete_account'])){
                       
                       
                        echo "<p class='custom-name'> <h1>Hi</h1></h2>$c_name;</h2></p>";
                    }

                    }

                    
            }
         }

        //this is supposed to give a shot for a customer to modify its account this requires getting elements from customer_login.php
       if(isset($_GET['edit_account'])){


            include("edit_account.php");



       }
       if(isset($_GET['delete_account'])){


        include("delete_account.php");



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