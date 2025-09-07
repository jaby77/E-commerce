<?php
if(isset($_POST['productID'])){
include_once "connect.php";
  // collect value of input field
  $productID = $_POST['productID']; 

	  $sql = "DELETE FROM tbl_product
			WHERE productID=$productID";



	if ($con->query($sql) === TRUE) {
	  echo "Deleted successfully";
	} else {
	  echo "Error: " . $sql . "<br>" . $con->error;
	}

	$con->close();
}
?>