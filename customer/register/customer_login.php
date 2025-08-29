<!DOCTYPE html>

<?php

include("includes/db.php");
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="register/Register.css">
    <title>Login/Register</title>
</head>
<body>
  <div class="cont">
    <div class="form sign-in" >
    <form method="post" action="">
      <h2 >Login</h2>
      <label>
        <span> Email Address</span>
        <input type="text" name="email" required>
      </label>
      <label>
        <span> Password </span>
        <input type="password" name="pass" id="myInput" required>
        <input type="checkbox" onclick="myFunction()">
      </label>
      <button class="submit" type="submit" name="login">Login</button>
      <p class="forgot-pass"><a href="checkout.php?forgot_pass">Forgot Password ?</a></p>
<?php

if(isset($_POST['login'])){

  $c_email =$_POST['email'];
  $c_pass =$_POST['pass'];

  $sel_c = "select * from customers where customer_pass='$c_pass' AND customer_email='$c_email'";
  $run_c = mysqli_query($con, $sel_c);
  $check_customer = mysqli_num_rows($run_c);

  if($check_customer==0){

    echo "<script>alert('fill out the form correctly and try again' )</script>";
    exit();

  }
  $ip = getIp();
  $sel_cart = "select * from cart where ip_add='$ip'";
  $run_cart = mysqli_query($con, $sel_cart); 
  $check_cart = mysqli_num_rows($run_cart);

  if($check_customer>0 AND $check_cart==0){

    $_SESSION['customer_email']=$c_email;

    echo"<script>alert('you are in')</script>";
    echo"<script>window.open('customer/my_account.php','_self')</script>";


  }
  else{

    $_SESSION['customer_email']=$c_email;

    echo"<script>alert('you are in')</script>";
    echo"<script>window.open('checkout.php','_self')</script>";
  }
}


?>


      <div class="social-media">
        <ul>
            <li><img src="pics/Facebook.png"></li>
            <li><img src="pics/Twitter.png"></li>
            <li><img src="pics/Instagram.png"></li>
        </ul>  
        </form>
      </div>
    </div> 
      
    <div class="sub-cont">
      <div class="img">
        <div class="img-text m-up">
           <h2>Wanna Join us?</h2>
           <p>Register to join the big market! on your hands..</p>
           <h2>ዓሚልና ይኹኑ</h2>
      </div>
        <div class="img-text m-in">  
          <h2>Have you joined already?</h2>
          <p>just login here and discover great amount of new opportunities!</p>
          <h2>አብዚ ይሸምቱ</h2>
      </div>
      <div class="img-btn">
        <span class="m-up">Click here</span>
        <span class="m-in">Sign-In</span>
      </div>
     </div>
      <div class="form sign-up">
      <form method="post" action="" enctype="multipart/form-data">
      
        
        <label>
          <span>Name</span>
          <input type="text" name="c_name" required>
        </label>
        
        <label>
          <span>Email</span>
          <input type="email" name="c_email" required>
        </label>
        <label>
          <span>Password</span>
          <input type="password" name="c_pass" required>
        </label>
        <label>
          <span>Contact</span>
          <input type="text" name="c_contact" required>
          </label>
          <label>
          <span>Address</span>
          <input type="text" name="c_address" required>
          </label> 
        
        <label>
          <span>hometown</span>
          <select name="c-hometown" required >
               <option></option>
                <option>Adigrat</option>
                <option>Adwa</option>
                <option>Aksum</option>
                <option>Alamata</option>
                <option>Humera</option>
                <option>Mekelle</option>
                <option>Shire</option>
                <option>Wukro</option>
          </select> 
          </label>
          <label>
          <span>Image</span>
          <input type="file" name="c_image" required>
          </label>
          <button type="submit" name="register" class="submit">Register Now</button>

      </div>
    </div>
    
    </form>
  </div>

  <div>
  <h6>NegadRas</h6>
  </div>
<script type="text/javascript" src="js/login.js"></script>
</body>
</html>
<?php


  if(isset($_POST['register'])){

      
      $ip =  getIp();
      
      $c_name = $_POST['c_name'];
      $c_email = $_POST['c_email'];
      $c_pass = $_POST['c_pass'];
      $c_hometown = $_POST['c_hometown'];
      $c_address = $_POST['c_address'];
      $c_contact = $_POST['c_contact'];
      $c_image = $_FILES['c_image']['name'];
      $c_image_tmp = $_FILES['c_image']['tmp_name'];

      move_uploaded_file($c_image_tmp,"customer/customer_images/$c_image");

     $insert_c = "insert into customers 
     (customer_ip,customer_name,customer_email,customer_pass,customer_hometown,customer_address,customer_contact,customer_image) 
      values('$ip','$c_name','$c_email','$c_pass','$c_hometown','$c_address','$c_contact','$c_image')";
    
      $run_c = mysqli_query($con, $insert_c);

    $sel_cart = "select * from cart where ip_add='$ip'";
    $run_cart = mysqli_query($con, $sel_cart); 
    $check_cart = mysqli_num_rows($run_cart);

    if($check_cart==0){

      $_SESSION['customer_email']=$c_email;

      echo"<script>alert('Account has been created sucessfully')</script>";
      echo"<script>window.open('customer/my_account.php','_self')</script>";
    }
    else{
      $_SESSION['customer_email']=$c_email;

      echo"<script>alert('Account has been created sucessfully')</script>";
      echo"<script>window.open('checkout.php','_self')</script>";
    }
  }
?>























