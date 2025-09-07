<div>
		<table border="1" width="75%" class="table table-hover table-bordered text-center">
			<tr>
				<th>Product</th>
				<th>Product Name</th>
				<th>Price</th>
				<th>Quantity</th>
				<th>Unit</th>
				<th>Imagename</th>
        <th>Action</th>
			</tr>
<?php
	include_once "connect.php";
    $sql_product= "SELECT * FROM tbl_product ORDER BY productname";
    $result_product = mysqli_query($con, $sql_product);

    if (mysqli_num_rows($result_product) > 0) {
        while($row = mysqli_fetch_array($result_product)) {
        	echo "<tr>";
	        	echo "<td>" ;
            echo "<img src='images/".$row['imagename']."' style='margin:auto; width:80px; height:80px;'> "; 
            echo "</td>";
	        	echo "<td>".$row['productname']."</td>";
	        	echo "<td>".$row['price']."</td>";
	        	echo "<td>".$row['quantity']."</td>";
	        	echo "<td>".$row['unit']."</td>";
            echo "<td>".$row['imagename']."</td>";
	        	echo "<td>";
	        		echo "<a href='#' id='".$row['productID']."' class='edit-product btn btn-outline-warning' data-bs-toggle='modal' data-bs-target='#product-modal'>Edit</a>";

	        		echo " <a href='#' id='".$row['productID']."' name='".$row['productname']."' class='delete-product btn btn-outline-danger' data-bs-toggle='modal' data-bs-target='#product-modal-delete'>Delete</a>";

              echo " <button data-id='".$row['productID']."' class='view-product btn btn-outline-primary' data-bs-toggle='modal' data-bs-target='#product-modal-view'>View</button>";

	        	echo "</td>";
        	echo "</tr>";
       }
    }
?>
		</table>
</div>

<script type="text/javascript">
	//when Edit link is clicked
      $(".edit-product").click(function(){
        $("#m-title").text("Edit product");
        $("#b-save").val("Save Changes");
              
        var productID =  $(this).attr("id");
        $.ajax({
            type:"POST", 
            url: "fetch-edit-product.php",   
            data:{productID:productID},
            cache:false,
            dataType:"JSON",
            success:function(data) {

              $('#productID_e').val(data.productID);
              $('#productname_e').val(data.productname);
              $('#price_e').val(data.price);
              $('#quantity_e').val(data.quantity);
              $('#unit_e').val(data.unit);
              $('#imagename_e').val(data.imagename);
              $('#description_e').val(data.description);
            }
          });
      });
	//when Add record is clicked
      $(".add-product").click(function(){
        $("#m-title").text("Register product");
        $("#b-save").val("Save");
        $("#product-form")[0].reset();      
       
      });
        //when delete icon is clicked
      $(".delete-product").click(function(){
        var productID =  $(this).attr("id");
        var firstname =  $(this).attr("name");
        //alert(product_ID);
        $("#to-delete").text(firstname);

        $(".btn-delete").click(function(){
          $.ajax({
            url:'delete-product.php',   // backend file: where your codes for saving were written.
            method:'POST',
            data: {productID:productID},
            success: function(response){ 
              $.ajax({
                  type:"POST", 
                  url: "fetch-product.php",   
                  data:{},
                  cache:false,
                  success:function(data) {
                    $("#list-product").html(data);
                  }
                });
            }
          });
        });
      });

//when view icon is clicked
      $(".view-product").click(function(){
       $("#m-title").text("View Product");
        
             var view = $(this).data('id');
              $.ajax({
                        url: 'view-product.php',
                        type: 'POST',
                        data: {view: view},
                        success: function(response){ 
                            $('.view').html(response); 
                            $('#product-modal-view').modal('show'); 
                        }
                    });
                });
    

</script>