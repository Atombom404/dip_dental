<?php
  $page_title = 'Suppliers';
  require_once('includes/load.php');
  page_require_level(2);
  $suppliers = find_all_suppliers();
?>
<?php include_once('layouts/header.php'); ?>
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
  <div class="row">
    <div class="col-md-8">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
          <strong>
            <span class="glyphicon glyphicon-list"></span>
            <span>Suppliers</span>
          </strong>
          <div class="pull-right">
            <a href="add_stock_entry.php" class="btn btn-primary btn-sm">Add Stock</a>
          </div>
        </div>
        <div class="panel-body">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($suppliers as $s): ?>
              <tr>
                <td><?php echo (int)$s['id']; ?></td>
                <td><?php echo remove_junk($s['name']); ?></td>
                <td><?php echo remove_junk($s['contact']); ?></td>
                <td>
                  <a href="supplier_transactions.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-info btn-xs">Transactions</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
<?php include_once('layouts/footer.php'); ?>
