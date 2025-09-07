<?php 
include "connect.php";
include('includes/navbar.php');


?><!-- Topbar -->
<nav class="navbar navbar-expand navbar-dark" style="background: linear-gradient(90deg, #b71c1c, #7f0000); box-shadow: 0 3px 15px rgba(183,28,28,0.8); border-radius: 0 0 15px 15px; padding: 0.5rem 1rem;">

  <!-- Sidebar Toggle (Topbar) -->
  <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle me-3" style="color: #ffcdd2; transition: color 0.3s;">
    <i class="fa fa-bars fa-lg"></i>
  </button>

  <!-- Title -->
  <div class="d-none d-sm-inline-block navbar-brand fw-bold fs-4 text-white me-auto user-select-none">
    Control Panel
  </div>

  <!-- User Info -->
  <ul class="navbar-nav ms-auto align-items-center">
    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: #ffcdd2; font-weight: 600;">
        <span class="d-none d-lg-inline small">Admin</span>
        <img class="img-profile rounded-circle" src="img/undraw_profile.svg" alt="Admin Profile" style="width: 42px; height: 42px; border: 2px solid #ffebee; box-shadow: 0 0 8px #b71c1c;">
      </a>
      <div class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3" aria-labelledby="userDropdown" style="background: #7f0000; min-width: 12rem; animation: fadeInDown 0.3s ease forwards;">
        <a class="dropdown-item text-white d-flex align-items-center gap-2" href="/TECHtonicshop/index.html" data-bs-toggle="modal" data-bs-target="#logoutModal" style="transition: background-color 0.3s;">
          <i class="fas fa-sign-out-alt fa-sm fa-fw text-danger"></i> Logout
        </a>
      </div>
    </li>
  </ul>
</nav>

<!-- Page Heading -->
<div class="container-fluid my-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-danger fw-bold">Product Management</h1>
    <a class="btn btn-danger fw-semibold shadow-sm" href="#" data-bs-toggle="modal" data-bs-target="#product-modal" style="transition: background-color 0.3s;">
      <i class="fas fa-plus-circle me-2"></i>Offer New Product
    </a>
  </div>

  <!-- Product List Placeholder -->
  <div id="list-product"></div>
</div>


<div class="modal fade" id="product-modal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <div class="modal-header bg-danger text-white rounded-top-4">
        <h4 class="modal-title fw-semibold" id="m-title">Product Details</h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="product-form" class="p-3" enctype="multipart/form-data">
        <input type="hidden" name="productID" id="productID_e" value="0">

        <div class="mb-3">
          <label for="productname_e" class="form-label text-danger fw-semibold">Product Name</label>
          <input type="text" name="productname" id="productname_e" placeholder="Enter Product Name" required class="form-control border-danger shadow-sm">
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="price_e" class="form-label text-danger fw-semibold">Price</label>
            <input type="text" name="price" id="price_e" placeholder="Enter Price" required class="form-control border-danger shadow-sm">
          </div>
          <div class="col-md-6 mb-3">
            <label for="quantity_e" class="form-label text-danger fw-semibold">Quantity</label>
            <input type="text" name="quantity" id="quantity_e" placeholder="Enter Quantity" required class="form-control border-danger shadow-sm">
          </div>
        </div>

        <div class="mb-3">
          <label for="unit_e" class="form-label text-danger fw-semibold">Unit</label>
          <input type="text" name="unit" id="unit_e" placeholder="Enter Unit" required class="form-control border-danger shadow-sm">
        </div>

        <div class="mb-3">
          <label for="imagename_e" class="form-label text-danger fw-semibold">Image Name</label>
          <input type="text" name="imagename" id="imagename_e" placeholder="Enter Image Name" required class="form-control border-danger shadow-sm">
        </div>

        <div class="mb-3">
          <label for="description_e" class="form-label text-danger fw-semibold">Description</label>
          <textarea name="description" id="description_e" placeholder="Enter Description" rows="5" required class="form-control border-danger shadow-sm"></textarea>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-danger fw-bold">Save</button>
          <button type="button" class="btn btn-outline-danger fw-semibold" data-bs-dismiss="modal">Close</button>
        </div>
      </form>

    </div>
  </div>
</div>


<div class="modal fade" id="product-modal-delete" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <div class="modal-header bg-danger text-white rounded-top-4">
        <h4 class="modal-title">Delete Record</h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <p>Are you sure you want to delete this record?</p>
        <p class="alert alert-warning mb-0" id="to-delete"></p>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-danger fw-bold btn-delete" data-bs-dismiss="modal">Yes</button>
        <button type="button" class="btn btn-outline-danger fw-semibold" data-bs-dismiss="modal">No</button>
      </div>

    </div>
  </div>
</div>

<div class="modal fade" id="product-modal-view" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <div class="modal-header bg-danger text-white rounded-top-4">
        <h4 class="modal-title" id="m-title">View Details</h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body view p-3"></div>

    </div>
  </div>
</div>


<style>
  /* Animations */
  @keyframes fadeInDown {
    0% {
      opacity: 0;
      transform: translateY(-15px);
    }
    100% {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Button hover */
  .btn-danger:hover, .btn-outline-danger:hover {
    opacity: 0.85;
  }

  /* Inputs focus */
  .form-control:focus {
    border-color: #b71c1c !important;
    box-shadow: 0 0 8px #b71c1c !important;
  }

  /* Modal fade effect override for smooth red theme */
  .modal.fade .modal-dialog {
    transform: translateY(-30px);
    transition: transform 0.3s ease-out;
  }

  .modal.fade.show .modal-dialog {
    transform: translateY(0);
  }

  /* Scrollbar for textarea */
  textarea.form-control {
    resize: vertical;
  }
</style>

<script type="text/javascript">
  $(document).ready(function(){
              $.ajax({
                  type:"POST", 
                  url: "fetch-product.php",   
                  data:{},
                  cache:false,
                  success:function(data) {
                    $("#list-product").html(data);
                  }
                });
  });
        // when the SAVE CHANGES button is clicked
        $('#product-form').on("submit", function(event){
         

          var product_form = $("#product-form").serialize(); 
          //alert(product_form);
          $.ajax({
            url:'saving-product.php',
            method:'POST',
            data: product_form,
            success: function(response){ 
              //alert(response);
              $('#product-form').modal('hide');
              
                $.ajax({
                    type:"POST", 
                    url: "fetch-product.php",   
                    data:{},
                    cache:false,
                    success:function(data) {
                      $("#list-product").html(data);
                    }
                  });
                var cur_btn = $("#b-save").val();
                if (cur_btn == "Save") {
                  $("#product-form")[0].reset();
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