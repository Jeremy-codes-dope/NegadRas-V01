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
	 <form method="get" action="results.php" enctype="multipart/form-data">
            <input type="text" class="search-text-area" name="user_query" placeholder="Search..">
			<button  type="submit"  name="search" class="search" value="search"> <img src='pics/searchicon.png'></button>
</form>
      </div>
	<!--shopping cart-->
	  <div id="shopping-cart">
		<span ><a href="cart.php" class="crt">My-cart<h6 class="t-items"><?php total_items();?></h6></a></span>

	  </div>
	  <?php

		if(!isset($_SESSION['customer_email'])){

			echo "<a href='checkout.php' class='login'>Login</a>";
		}
		else{

			echo "<a href='logout.php'  class='logout'>Logout</a>";

		}
      ?>
		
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
		<?php cart(); ?>
		
	   <div id="product_box">
			<form actiom="" method="post" enctype="multipart/form-data">
			<table align-item="center" width="700px" class="cart-table">
				
				<tr align-item="center">
				    <th>products</th>
				     <th>remove</th>
					<th>quantity</th>
					<th>total price</th>
				</tr>

<?php

  //fetching the orders into the cart          

$total = 0;

global $con;

$ip =getIp();
$sel_price = "select * from cart where ip_add='$ip'";

$run_price = mysqli_query($con, $sel_price);
while($p_price = mysqli_fetch_array($run_price)){
	$pro_id = $p_price['p_id'];

	$pro_price = "select * from products where product_id='$pro_id'";

	$run_pro_price = mysqli_query($con,$pro_price);
	while ($pp_price = mysqli_fetch_array($run_pro_price)){

	   
		$product_price = array( $pp_price['product_price']);
		
        $product_title = $pp_price['product_title'];
        
        $product_image = $pp_price['product_image'];
		$single_price = $pp_price['product_price'];
		$values= array_sum($product_price);
		$total +=$values
	
?>

<tr align-item="center">
<td>
<img src="admin-area/product_images/<?php echo $product_image;?>" width="100px" heigth="100px"><br>
<?php echo $product_title; ?>
</td>

<td><input type="checkbox" name="remove[]" value="<?php echo $pro_id;?>"></td>

<td><input type="text" class="qty"  name="qty" value="<?php echo $_SESSION['qty'];?>"></td>


<?php
//quantity and sub total values

	  
	   if(isset($_POST['update_cart'])){
		   $qty = $_POST['qty'];

		   $update_qty ="update cart set qty='$qty'";
		   $run_qty = mysqli_query($con, $update_qty);

		   $_SESSION['qty']=$qty;
		   $total = $total*$qty;
		}  
	 
	 ?>
	   


<td><?php echo $single_price ?> <b>Br</b></td>
</tr>


<?php } } ?>

<tr align-item="right">
	<td class="sub-txt"colspan="5"><b>sub-total</b></td>
	<td><h1 class='sub-total'><?php echo $total . " Br" ;?></h1></td>
</tr>
<tr>
	<td><input class="update" type="submit" name="update_cart" value="Update Cart"></td>
	<td><input class="continue" type="submit" name="continue" value="continue shopping"></td>
	<td><a class="c-out" href="checkout.php">Checkout</a></td>
	</tr>
</table>
	</form>
<?php
//update cart function and remove products
	  
   // i have taken out a function curly braces from here that functions the quantity from folder4 episode6 vedio
	
	global $con;

     $ip = getIp();

     if(isset($_POST['update_cart'])){

		foreach($_POST['remove'] as $remove_id){
			$delete_product = "delete from cart where p_id='$remove_id' AND ip_add='$ip'";
			$run_delete = mysqli_query($con, $delete_product);
			if($run_delete){
				echo "<script>window.open('cart.php','_self')</script>";
			}
		}


		echo @$up_cart = updatecart();
         
		
	


		//continue shopping button	
		// not working quite good but supposed to get you back to main page
if(isset($_POST['continue'])){
	

	echo "<script>window.open('index.php','_self')</script>";

	  }
	

}
	

?>

	

	
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap-4.3.1.js"></script>
	<script src="projects/js/k2.js"></script>
  </body>
</html>