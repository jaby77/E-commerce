<?php
include "connect.php";

$view = intval($_POST['view']);

$sql = "SELECT * FROM tbl_product WHERE productID = $view";
$result = mysqli_query($con, $sql);

while ($row = mysqli_fetch_array($result)) {
?>
  <div style="
    max-width: 800px;
    margin: 30px auto;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 12px 25px rgba(211, 82, 102, 0.3);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    overflow: hidden;
    display: flex;
    flex-wrap: wrap;
    border: 2px solid #d35266;
  ">
    <div style="
      flex: 1 1 280px;
      padding: 30px;
      min-width: 280px;
      background: linear-gradient(135deg, #ffeaea 0%, #fff0f0 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      border-right: 2px solid #d35266;
    ">
      <img src="images/<?php echo htmlspecialchars($row['imagename']); ?>" 
           alt="<?php echo htmlspecialchars($row['productname']); ?>"
           style="width: 220px; height: 220px; object-fit: cover; border-radius: 16px; box-shadow: 0 8px 20px rgba(211, 82, 102, 0.4);">
    </div>
    <div style="
      flex: 2 1 480px;
      padding: 35px 40px;
      color: #8b1d23;
      display: flex;
      flex-direction: column;
      justify-content: center;
    ">
      <h2 style="
        margin: 0 0 15px;
        font-size: 28px;
        font-weight: 700;
        color: #d35266;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        border-bottom: 2px solid #d35266;
        padding-bottom: 10px;
      ">
        <?php echo htmlspecialchars($row['productname']); ?>
      </h2>

      <p style="
        font-size: 16px;
        font-weight: 600;
        color: #b94a4a;
        margin-bottom: 30px;
        letter-spacing: 0.3px;
      ">
        <?php echo nl2br(htmlspecialchars($row['description'])); ?>
      </p>

      <div style="
        font-size: 20px;
        font-weight: 700;
        color: #a12733;
        border-top: 2px solid #d35266;
        padding-top: 15px;
        width: fit-content;
      ">
        Price: ₱<?php echo number_format($row['price'], 2); ?>
      </div>
    </div>
  </div>
<?php 
}
?>
