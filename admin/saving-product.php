<?php
if(isset($_POST['productID'])){
include_once "connect.php";
  // collect value of input field
  $productID = $_POST['productID']; 
  $productname = $_POST['productname'];
  $price = $_POST['price'];
  $quantity = $_POST['quantity'];
  $unit = $_POST['unit'];
  $imagename = $_POST['imagename'];
  $description = $_POST['description'];

  if($productID!=0){
	  $sql = "UPDATE tbl_product
			SET productname = '$productname', price = '$price', quantity='$quantity',unit='$unit', imagename='$imagename', description='$description'
			WHERE productID=$productID";
  }else{
  	$sql = "INSERT INTO tbl_product (productname,price,quantity,unit,imagename,description)
           VALUES('$productname','$price','$quantity','$unit','$imagename','$description')";  	
  }


	if ($con->query($sql) === TRUE) {
	  echo "<script>
            alert('Saved, successfully!');
          </script>";
	} else {
	  echo "Error: " . $sql . "<br>" . $con->error;
	}

	$con->close();
}
?>