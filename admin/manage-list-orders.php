<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<div class="container my-4">
  <div class="card shadow border-0 rounded-4">
    <div class="card-header bg-danger text-white text-center fs-4 fw-bold">
      <i class="fas fa-clipboard-list me-2"></i>Manage Customer Orders
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle text-center" id="ordersTable">
          <thead class="table-danger">
            <tr>
              <th>Customer ID</th>
              <th>Customer Name</th>
              <th>Orders</th>
              <th>Total Payment</th>
              <th>Shipping Address</th>
              <th>MoP</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
<?php
  include_once "connect.php";
  $sql_product = "SELECT * FROM tbl_orders";
  $result_product = mysqli_query($con, $sql_product);

  if (mysqli_num_rows($result_product) > 0) {
      while($row = mysqli_fetch_array($result_product)) {
          $status = strtolower($row['status']);
          $statusClass = match($status) {
              'pending'   => 'badge bg-warning text-dark',
              'shipped'   => 'badge bg-primary',
              'delivered' => 'badge bg-success',
              'cancelled' => 'badge bg-danger',
              default     => 'badge bg-secondary'
          };

          echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['name']}</td>";
            echo "<td>{$row['products']}</td>";
            echo "<td>₱ ".number_format($row['total_amount'], 2)."</td>";
            echo "<td>{$row['address']}</td>";
            echo "<td>{$row['mop']}</td>";
            echo "<td><span class='px-3 py-1 rounded-pill {$statusClass} text-capitalize'>{$row['status']}</span></td>";
            echo "<td>";
              // Status update buttons
              echo "<div class='btn-group' role='group'>";
              echo "<button class='btn btn-sm btn-outline-warning update-status' data-id='{$row['id']}' data-status='pending'>Pending</button>";
              echo "<button class='btn btn-sm btn-outline-primary update-status' data-id='{$row['id']}' data-status='shipped'>Shipped</button>";
              echo "<button class='btn btn-sm btn-outline-success update-status' data-id='{$row['id']}' data-status='delivered'>Delivered</button>";
              echo "<button class='btn btn-sm btn-outline-danger update-status' data-id='{$row['id']}' data-status='cancelled'>Cancelled</button>";
              echo "</div>";

              // Delete button remains
              echo " <button class='btn btn-sm btn-outline-danger delete-order ms-2' id='{$row['id']}' name='{$row['name']}' data-bs-toggle='modal' data-bs-target='#order-modal-delete'>";
              echo "<i class='fas fa-trash-alt'></i> Delete</button>";
            echo "</td>";
          echo "</tr>";
      }
  }
?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
  .table-hover tbody tr:hover {
    background-color: rgba(255, 205, 210, 0.2);
    transition: all 0.3s ease;
  }

  .table th {
    background: linear-gradient(to right, #b71c1c, #7f0000);
    color: white;
    text-transform: uppercase;
    font-size: 0.875rem;
  }

  .badge {
    font-size: 0.75rem;
  }

  .card-header {
    letter-spacing: 0.5px;
  }

  .btn-outline-warning:hover,
  .btn-outline-danger:hover,
  .btn-outline-primary:hover,
  .btn-outline-success:hover {
    opacity: 0.9;
    transform: scale(1.05);
    transition: 0.2s ease;
  }
</style>

<!-- JQuery & Bootstrap JS should be loaded before this script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
  // Update order status via AJAX
  $(".update-status").click(function() {
    var id = $(this).data("id");
    var status = $(this).data("status");

    $.ajax({
      type: "POST",
      url: "update-oder-status.php",
      data: { id: id, status: status },
      success: function(response) {
        alert("Status updated to " + status);
        // Refresh the orders table or the container that holds it
        $.ajax({
          type: "POST",
          url: "manage-list-orders.php", // Adjust if needed
          success: function(data) {
            $("#list-orders").html(data);
          },
          error: function() {
            location.reload(); // fallback reload page if ajax fails
          }
        });
      },
      error: function() {
        alert("Error updating status");
      }
    });
  });

  // Delete order functionality remains unchanged
  $(".delete-order").click(function() {
    var id = $(this).attr("id");
    var name = $(this).attr("name");
    $("#to-delete").text(id + ". " + name);

    $(".btn-delete").click(function() {
      $.ajax({
        url: 'delete-orders.php',
        method: 'POST',
        data: { id: id },
        success: function(response) {
          $.ajax({
            type: "POST",
            url: "manage-list-orders.php",
            success: function(data) {
              $("#list-orders").html(data);
            }
          });
        }
      });
    });
  });
});
</script>
