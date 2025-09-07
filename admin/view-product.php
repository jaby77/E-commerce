<?php
include "connect.php";
 
$view = $_POST['view'];
 
$sql = "SELECT * FROM tbl_product WHERE productID=".$view;
$result = mysqli_query($con,$sql);
while( $row = mysqli_fetch_array($result) ){
?>
<table border='0' width='100%'>
<tr>
    <td width="100"><img src="images/<?php echo $row['imagename']; ?>" style="margin:auto; width:200px; height:200px; ">
    <td style="padding:10px;">
    <p>Product Name : <strong><?php echo $row['productname']; ?></strong></p>
    <p>Description :<strong> <?php echo $row['description']; ?></strong></p>
    </td>
</tr>
</table>
 
<?php 
	} 
?>