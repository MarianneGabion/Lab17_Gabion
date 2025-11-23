<?php
$page = 'Orders';
?>
<!doctype html>
<html lang="en">
<?php include 'component/head.php'; ?>
<body>
<?php include 'component/nav.php'; ?>


<div class="container-fluid">
  <div class="row">
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Orders</h1>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>Invoice #</th>
              <th>Customer Name</th>
              <th>Date</th>
              <th>Sub Total</th>
              <th>Tax</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['inv_number'] ?></td>
                <td><?= $row['cus_fname'] . ' ' . $row['cus_lname'] ?></td>
                <td><?= date('d M Y', strtotime($row['inv_date'])) ?></td>
                <td><?= number_format($row['inv_subtotal'], 2) ?></td>
                <td><?= number_format($row['inv_tax'], 2) ?></td>
                <td><?= number_format($row['inv_total'], 2) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="js/dashboard.js"></script>
</body>
</html>
