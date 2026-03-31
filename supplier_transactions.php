<?php
  $page_title = 'Supplier Transactions';
  require_once('includes/load.php');
  page_require_level(2);

  if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    $session->msg('d','Supplier id not provided.');
    redirect('suppliers.php', false);
  }

  $supplier_id = (int)$_GET['id'];
  $supplier = find_supplier_by_id($supplier_id);
  if(!$supplier){
    $session->msg('d','Supplier not found.');
    redirect('suppliers.php', false);
  }

  $transactions = find_stock_by_supplier($supplier_id);
?>
<?php include_once('layouts/header.php'); ?>
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
  <div class="row">
    <div class="col-md-10">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
          <strong>
            <span class="glyphicon glyphicon-file"></span>
            <span>Transactions for <?php echo remove_junk($supplier['name']); ?></span>
          </strong>
          <div class="pull-right">
            <a href="add_stock_entry.php" class="btn btn-primary btn-sm">Add Stock</a>
          </div>
        </div>
        <div class="panel-body">
          <?php if($transactions): ?>
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Date</th>
                <th>Product</th>
                <th>Arrived</th>
                <th>Issued</th>
                <th>Remarks</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($transactions as $t): ?>
              <tr>
                <td><?php echo read_date($t['date']); ?></td>
                <td><?php echo remove_junk($t['product_name']); ?></td>
                <td class="text-right"><?php echo (int)$t['arrived']; ?></td>
                <td class="text-right"><?php echo (int)$t['issued']; ?></td>
                <td><?php echo remove_junk($t['remarks']); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php else: ?>
            <p class="text-muted">No transactions for this supplier.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php include_once('layouts/footer.php'); ?>
