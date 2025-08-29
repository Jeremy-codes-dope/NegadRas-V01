<style>
    *, *:before, *:after{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Nunito', sans-serif;
}

body{
    
    justify-content: center;
    align-items: center;
    background: whitesmoke;
    font-family: MV Boli;
}

input, button{
    border: none;
    outline: none;
    background: none;
}

.password{
    background-color: aqua;
}

.cont{
    overflow: hidden;
    position: relative;
    width: 650px;
    height: auto;
    background: #fff;
    box-shadow: 0 19px 38px rgba(0,0,0,0.3), 0 15px 12px rgba(0,0,0,0.22);
    justify-content: center;
    position: absolute;
    top: 100px;
    right:-40px;
}
.form{
    position: relative;
    width: 640px;
    height: 100%;
    padding: 50px 30px;
    transform: 1.2s ease-in-out;
    transition: -webkit-transform 1.2s ease-in-out;
    transition: transform 1.2s ease-in-out;
    transition: transform 1.2s ease-in-out, -webkit-transform 1.2s ease-in-out;
}

h2{
    width: 100%;
    font-size: 30px;
    text-align: center;
 }

label{
    display: block;
    width: 260px;
    margin: 25px auto;
    text-align: center;
}

label span{
    font-size: 14px;
    font-weight: 600;
    color: #505f75;
    text-transform: uppercase;

}

input{
    display: block;
    width: 100%;
    margin-top: 5px;
    font-size: 16px;
    padding-bottom: 5px;
    border-bottom: 1px solid rgba(109, 93, 93, 0.4);
    text-align: center;
    font-family: 'Nunito', sans-serif;
}

button{
    display: block;
    margin: 0 auto;
    width: 260px;
    height: 36px;
    border-radius: 30px;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
}

.submit{
    margin-top: 40px;
    margin-bottom: 30px;
    text-transform: uppercase;
    font-weight: 600;
    font-family: 'Nunito', sans-serif;
    background: -webkit-linear-gradient(left,  rgb(243, 194, 104), orangered);
}

.submit:hover{
    background: -webkit-linear-gradient(left, orangered,  rgb(243, 194, 104));
}

</style>
<?php
include("includes/db.php");

$user = $_SESSION['customer_email'];
       $get_customer = "select * from customers where customer_email='$user'";
       $run_customer = mysqli_query($con, $get_customer);
       $row_customer = mysqli_fetch_array($run_customer);
       
       $c_id = $row_customer['customer_id'];
       $name = $row_customer['customer_name'];
       $email = $row_customer['customer_email'];
       $pass = $row_customer['customer_pass'];
       $contact = $row_customer['customer_contact'];
       $address = $row_customer['customer_address'];
       $hometown = $row_customer['customer_hometown'];
       $image = $row_customer['customer_image'];
       
       

       



?>


<!--Account editing content-->
<div class="cont">
<div class="form sign-up">
      <form method="post" action="" enctype="multipart/form-data">
      
        
        <label>
          <span>Name</span>
          <input type="text" name="c_name" value="<?php echo $name; ?>" required>
        </label>
        
        <label>
          <span>Email</span>
          <input type="email" name="c_email" value="<?php echo $email; ?>" required>
        </label>
        <label>
          <span>Password</span>
          <input type="password" name="c_pass" value="<?php echo $pass; ?>" required>
        </label>
        <label>
          <span>Contact</span>
          <input type="text" name="c_contact" value="<?php echo $contact; ?>" required>
          </label>
          <label>
          <span>Address</span>
          <input type="text" name="c_address" value="<?php echo $address; ?>" required>
          </label> 
        
        <label>
          <span>hometown</span>
          <select name="c_hometown"  disabled >
               <option><?php echo $hometown; ?></option>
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
          <input type="file" name="c_image" ><img src="customer_images/<?php echo $image; ?>" width="200px" height="200px">
          </label>
          <button type="submit" name="update" class="submit">UPDATE ACCOUNT</button>
        </form>
     </div>
     <div>
  <h6>NegadRas</h6>
  </div>
    </div>
  </div>
</div>



<?php


  if(isset($_POST['update'])){

      
      $ip =  getIp();
      $customer_id =$c_id;
      $c_name = $_POST['c_name'];
      $c_email = $_POST['c_email'];
      $c_pass = $_POST['c_pass'];
      $c_hometown = $_POST['c_hometown'];
      $c_address = $_POST['c_address'];
      $c_contact = $_POST['c_contact'];
      $c_image = $_FILES['c_image']['name'];
      $c_image_tmp = $_FILES['c_image']['tmp_name'];

      move_uploaded_file($c_image_tmp,"customer_images/$c_image");

     $update_c = "update customers set customer_name ='$c_name', customer_email='$c_email', customer_pass='$c_pass', customer_contact='$c_contact',
     customer_address='$c_address', customer_hometown='$c_hometown', customer_image='$c_image' 
     where customer_id='$customer_id'";
    
      $run_update = mysqli_query($con, $update_c);

    if($run_update){

      echo "<script>alert('you have sucessfully updated your account')</script>";
      echo "<script>window.open('my_account.php','_self')</script>";
    }

  }
?>

