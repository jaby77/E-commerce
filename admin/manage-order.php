<?php 
include "connect.php";
include('includes/header.php');
include('includes/navbar.php');


?>
    
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                   
                    <div
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div>
                            <h1 class="h3 mb-0 text-gray-800">Manage Orders</h1>
                        </div>
                    </div>



                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
    
                        </li>


                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
                <div class="container-fluid">

                <!-- Begin Page Content -->
            <div id="list-orders">
    
            </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

<!-- The Modal-EDIT -->
<div class="modal fade" id="orders-edit-modal">
  <div class="modal-dialog modal-fullscreen-lg-down">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title" id="m-title"></h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <form id="status-form" class="form-group" enctype="multipart/form-data">
          <div class="modal-body">
              <input type="hidden" name="id" id="id_e">
          <label for="name" class="form-label">Customer Name: </label>
              <input type="text" placeholder="Enter Customer Name" name="name" id="name_e" required class="form-control" >
          <label for="products" class="form-label">Orders: </label>
              <input type="text" placeholder="Enter Orders" name="products" id="products_e" required class="form-control" >
          <label for="total_amount" class="form-label">Total Payment: </label>
              <input type="text" placeholder="Enter Total Payment" name="total_amount" id="total_e" required class="form-control" >
          <label for="address" class="form-label">Shipping Address: </label>
              <input type="text" placeholder="Enter Shipping Address" name="address" id="address_e" required class="form-control" >
          <label for="status" class="form-label">Edit Status: </label>
              <input type="text" placeholder="Enter Status" name="status" id="status_e" required class="form-control" >
          </div>
         
          <!-- Modal footer -->
          <div class="modal-footer">
              <input type="submit" name="btn-saving" class="btn btn-primary" id="b-save">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
          </div>
      </form>

    </div>
  </div>
</div>
 
<!-- The Modal-DELETE -->
<div class="modal fade" id="order-modal-delete">
  <div class="modal-dialog modal-fullscreen-lg-down">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Delete Record</h4>
        <button type="button" class="btn-cancel btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <div>
          <p>Are you sure you want to delete this order?</p>
          <p class="alert alert-warning" id="to-delete"></p>
          
        </div>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
          <button type="submit" name="btn-update" class="btn-delete btn btn-danger" data-bs-dismiss="modal">Yes</button>
        <button type="button" class="btn-cancel btn btn-primary" data-bs-dismiss="modal">No</button>
      </div>

    </div>
  </div>
</div>


<script type="text/javascript">
   $(document).ready(function(){
              $.ajax({
                  type:"POST", 
                  url: "manage-list-orders.php",   
                  data:{},
                  cache:false,
                  success:function(data) {
                    $("#list-orders").html(data);
                  }
                });

  });
        // when the SAVE CHANGES button is clicked
        $('#status-form').on("submit", function(event){
          
          var status_form = $("#status-form").serialize(); 
          //alert(product_form);
          $.ajax({
            url:'saving-orders.php',
            method:'POST',
            data: status_form,
            success: function(response){ 
              //alert(response);
              $('#status-form').modal('hide');
              
                $.ajax({
                    type:"POST", 
                    url: "manage-list-orders.php",   
                    data:{},
                    cache:false,
                    success:function(data) {
                      $("#list-orders").html(data);
                    }
                  });
                var cur_btn = $("#b-save").val();
                if (cur_btn == "Save") {
                  $("#status-form")[0].reset();
                }
            }
          });
      });



</script>
<?php
include('includes/scripts.php');
include('includes/footer.php');
?>
</body>
</html>