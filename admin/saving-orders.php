<?php
if(isset($_POST['id'])){
include_once "connect.php";
  // collect value of input field
  $id = $_POST['id']; 
  $name = $_POST['name'];
  $products= $_POST['products'];
  $total_amount = $_POST['total'];
  $address = $_POST['address']; 
  $status = $_POST['status'];


	  $sql = "UPDATE tbl_orders
			SET name='$name', products='$products', total='$total', address='$address',
			status = '$status'
			WHERE id=$id";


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