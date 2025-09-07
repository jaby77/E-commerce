<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<div class="container my-4 animate__animated animate__fadeInUp">
  <div class="card border-0 shadow-lg rounded-4">
    <div class="card-header bg-gradient-red text-white text-center fs-4 fw-bold">
      <i class="fas fa-box-open me-2"></i>Customer Orders
    </div>
    <div class="card-body p-4">
      <div class="table-responsive">
        <table id="ordersTable" class="table table-hover table-bordered text-center align-middle mb-0">
          <thead class="table-danger">
            <tr>
              <th>Customer ID</th>
              <th>Customer Name</th>
              <th>Orders</th>
              <th>Shipping Address</th>
              <th>MoP</th>
              <th>Status</th>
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
                        echo "<td>{$row['address']}</td>";
                        echo "<td>{$row['mop']}</td>";
                        echo "<td><span class='$statusClass text-capitalize px-3 py-1 rounded-pill'>{$row['status']}</span></td>";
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<style>
.table-hover tbody tr:hover {
  background-color: rgba(255, 205, 210, 0.2);
  transition: all 0.3s ease-in-out;
}

.table th, .table td {
  vertical-align: middle;
}

.card {
  border-radius: 12px;
  overflow: hidden;
}

.table thead th {
  font-weight: bold;
  background: linear-gradient(to right, #b71c1c, #7f0000);
  color: #fff;
  letter-spacing: 0.5px;
}


  .bg-gradient-red {
    background: linear-gradient(90deg, #b71c1c, #7f0000);
  }

  .table-hover tbody tr:hover {
    background-color: rgba(255, 205, 210, 0.25);
    transform: scale(1.01);
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
  }

  .table th {
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .card {
    animation: floatIn 0.6s ease forwards;
  }

  @keyframes floatIn {
    from {
      transform: translateY(25px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }


</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Buttons for export -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
  $(document).ready(function () {
    $('#ordersTable').DataTable({
      dom: 'Bfrtip',
      buttons: ['excel', 'pdf', 'print'],
      responsive: true
    });
  });
</script>
