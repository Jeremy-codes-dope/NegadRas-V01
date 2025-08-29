<!DOCTYPE >
<?php
include("includes/db.php");
?>
<html>
<head>
    <title>Negadras product insertion</title>
    <!--the following script is a txt editor app file from the tutorial-->
<script src="//tinymce.cachefly.net/4.1/tinymce.min.js"></script>
<script>   
    tinymce.init({selector:'textarea'});
</script>
</head>
<body>
    <form action="insert_product.php" method="post" enctype="multipart/form-data">
        <table align-iem="center"  width="700" border-box="1">
            <tr align-item="center">

               <td colspan="8"><h2> Add a product </td>
            </tr>
            <tr>
                <td align-item="right">Product Title</td>
                <td><input type="text" name="product_title" size="70"required></td>
            </tr>
            <tr>
                <td align-item="right">Product category</td>
                <td>
                    <select name="product_cat" required>
                        <option>category</option>
                   
                    
                    <?php  
                             $get_cats = "select * from categories";
                             $run_cats = mysqli_query($con, $get_cats);

                             while ($row_cats=mysqli_fetch_array($run_cats)){

                                $cat_id = $row_cats['cat_id'];
                                $cat_title = $row_cats['cat_title'];

                             echo "<option value='$cat_id'>$cat_title<option>";
                        }
                    ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td align-item="right">Product brand</td>
                <td>
                <select name="product_brand">
                        <option>brand</option>
                   
                    
                    <?php  
                             $get_brands = "select * from brands";
                             $run_brands = mysqli_query($con, $get_brands);
                         
                             while ($row_brands=mysqli_fetch_array($run_brands)){
                         
                                 $brand_id = $row_brands['brand_id'];
                                 $brand_title = $row_brands['brand_title'];
                         
                             echo "<option value='$brand_id'>$brand_title<option>";
                             }
                    ?>
                    </select>

                </td>
            </tr>
            <tr>
                <td align-item="right">Product image</td>
                <td><input type="file" name="product_image" value="choose a file" required></td>
            </tr>
            <tr>
                <td align-item="right">Product price</td>
                <td><input type="text" name="product_price" required></td>
            </tr>
            <tr>
                <td align-item="right">Product descreption</td>
                <td><textarea name="product_desc" size="70" cols="70" rows="10"></textarea></td>
            </tr>
            <tr>
                <tr>
                    <td align-iten="right">Product keywords</td>
                    <td><input type="text" size="70" name="product_keywords" required></td>
                </tr>
                
                <td align-item="right" colspan="8"><input type="submit" name="insert_post" value="Add Item Now"></td>
            </tr>
        </table>
    </form>


</body>
</html>
<?php
    
    if(isset($_POST['insert_post'])) {
        //getting the textarea data
        $product_title = $_POST['product_title'];
        $product_cat= $_POST['product_cat'];
        $product_brand = $_POST['product_brand'];
        $product_price = $_POST['product_price'];
        $product_desc= $_POST['product_desc'];
        $product_keywords= $_POST['product_keywords'];
        //getting the image 
        $product_image = $_FILES['product_image']['name'];
        $product_image_tmp = $_FILES['product_image']['tmp_name'];
        move_uploaded_file($product_image_tmp,"product_images/$product_image");



         $insert_product = "insert into products 
        (product_cat,product_brand,product_title,product_price,product_desc,product_image,product_keywords)
         values('$product_cat','$product_brand','$product_title','$product_price','$product_desc','$product_image','$product_keywords')";
         
         //avoiding redendency of products in our table
         $insert_pro = mysqli_query($con, $insert_product);
         if($insert_pro) {
             echo "<script>alert('Product has been inserted!')</script>";
             echo "<script>window.open('insert_product.php','_self')</script>";
         }
    }

?>
