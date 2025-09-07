<?php
if(isset($_POST['productID'])){
      include_once 'connect.php';
      $productID = $_POST['productID'];

      $query1 = "SELECT * FROM tbl_product
      WHERE productID=$productID";
      $result1 = mysqli_query($con, $query1);

    

     $row1 = mysqli_fetch_array($result1);
     echo json_encode($row1);  

      	$con->close();

}
?>