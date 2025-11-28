<?php
$page = 'Customers';
?>
<!doctype html>
<html lang="en">
 <?php include '../component/head.php'; ?>
  <body>
 <?php include '../component/nav.php'; ?>   

<div class="container-fluid">
  <div class="row">
    <?php include '../component/sidebar.php'; ?>  

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Add Customer</h1>
        <a href="../customers.php" class="btn btn-secondary">Back to Customers</a>
      </div>

      <div class="col-md-6">
        <form action="add.php" method="POST">
          <div class="form-group">
            <label for="cus_fname">First Name</label>
            <input type="text" class="form-control" id="cus_fname" name="cus_fname" required>
          </div>
          <div class="form-group">
            <label for="cus_lname">Last Name</label>
            <input type="text" class="form-control" id="cus_lname" name="cus_lname" required>
          </div>
          <div class="form-group">
            <label for="cus_phone">Phone</label>
            <input type="text" class="form-control" id="cus_phone" name="cus_phone" required>
          </div>
          <button type="reset" class="btn btn-secondary">Reset</button>
          <button type="submit" class="btn btn-primary">Save Customer</button>
        </form>
      </div>

    </main>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
<script src="../js/dashboard.js"></script>
</body>
</html>
