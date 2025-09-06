<!DOCTYPE html>
 <?php
    $product_name = "";
    $product_price ="";
    $product_quantity ="";
    $product_category = "";
    $product_expiry_date = "";
    $product_name_error = "";
    $product_price_error = "";
    $product_quantity_error ="";    
    $product_category_error ="";
    $product_expiry_date_error ="";
    $product_status_error = "";
    ?>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
    $product_name = trim(htmlspecialchars($_POST["product_name"]));
        if (empty($product_name)){
            $product_name_error = "Product name is required.";
        }
        if (empty($_POST['product_price'])){
            $product_price_error = "Product price is required";
        }
          elseif (!is_numeric($_POST['product_price']) || $_POST['product_price'] < 0) {
                    $product_price_error = "Please enter a valid price" ;
                    }            
            else {
                    $product_price = number_format($_POST["product_price"], 2); }
        if (empty($_POST['quantity'])){
            $product_quantity_error = "Product quantity is required";
        }
          elseif (!is_numeric($_POST['quantity']) || $_POST['quantity'] < 0) {
                    $product_price_error = "Please enter valid quantity" ;
                    }            
            else {
                    $product_quantity = ($_POST["quantity"]); }
        if (empty($_POST['category'])) {
                    $product_category_error ="Category is required";       
                    } 
           else {
                   $product_category = $_POST['category'];}
        if (empty($_POST['expiration_date'])) {
                    $product_expiry_date_error = "Expiration date is required";                 
                }
            elseif (strtotime($_POST['expiration_date']) < strtotime(date("Y-m-d"))) {
                    $product_expiry_date_error = "Please input valid expiry date.";   }
                    else {
                           $product_expiry_date = $_POST['expiration_date'];   }
       if (empty($_POST['status'])) {
                     $product_status_error = "Status is required";           }
       if (empty($product_name_error) && empty($product_price_error) && empty($product_quantity_error) && empty($product_category_error) && empty($product_expiry_date_error) && empty($product_status_error)) {
                      header("Location: redirect.php");
                      exit(); }       
    }
    ?> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Forms</title>
</head>
<body>
    <div class="form-container">
    <form class="product-form" action="" method="post">
        <div class="productName">
        <label>Product Name</label>
        <input type="text" name="product_name" value="<?php echo $product_name ?>"> <br>
        <p style="color:red; margin:red; "><?php echo $product_name_error ?>  </p>
        </div>
        <div class="productPrice">
        <label>Product Price</label>
        <input type="text" name="product_price" value="<?php echo $product_price?>"> <br>
        <p style="color:red; margin:red; "><?php echo $product_price_error ?>  </p>
        </div>
        <div class="category">
        <label>Category</label>
        <select name="category">
        <option value="">>-- Select Category</option>
        <option value="category A" <?php if($product_category == "category A") echo "selected";?>>Category A</option>
        <option value="category B" <?php if($product_category == "category B") echo "selected";?>>Category B</option>
        <option value="category C" <?php if($product_category == "category C") echo "selected";?>>Category C</option>
        </select><br>
        <p style="color:red; margin:red; "><?php echo $product_category_error ?>  </p>        
        </div>
        <div class="quantity">
        <label>Quantity</label>
        <input type="number" name="quantity" value="<?php echo $product_quantity?>"><br>
        <p style="color:red; margin:red; "><?php echo $product_quantity_error ?>  </p>
        </div>
        <div class="expirationDate">
        <label>Expiration Date</label>
        <input type="date" name="expiration_date" value="<?php echo $product_expiry_date ?>"><br>
        <p style="color:red; margin:red; "><?php echo $product_expiry_date_error ?>  </p>
       <div class="status">
    <label>Status</label>
    <div class="radio-group">
        <label class="radio-option">
            <input type="radio" name="status" value="active" <?php if($_POST['status'] =="active") echo "checked"?>>
            <span>Active</span>
        </label>
        <label class="radio-option">
            <input type="radio" name="status" value="inactive" <?php if($_POST['status'] =="inactive") echo "checked"?>>
            <span>Inactive</span>
        </label>
    </div>
    <p style="color:red; margin:red; "><?php echo $product_status_error ?></p>
</div>
        <input type="submit" value="Save Product">
    </form>
</div>
    

</body>
</html>
