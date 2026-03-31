<?php
  $page_title = 'Add Stock Entry';
  require_once('includes/load.php');
  page_require_level(3);

  if(isset($_POST['add_stock'])){
    $req_fields = array('product-id');
    validate_fields($req_fields);
    if(empty($errors)){
      $p_id = $db->escape((int)$_POST['product-id']);
      $arrived = $db->escape((int)$_POST['arrived']);
      $issued  = $db->escape((int)$_POST['issued']);
      $date    = $db->escape($_POST['date']);
      $date    = $date === '' ? make_date() : $date;
      $remarks  = isset($_POST['remarks']) ? $db->escape($_POST['remarks']) : '';

      // determine supplier: either existing supplier_id or new supplier name
      $supplier_input = isset($_POST['supplier_id']) ? $_POST['supplier_id'] : '';
      $supplier_new   = isset($_POST['supplier_new']) ? trim($_POST['supplier_new']) : '';
      $supplier = '';
      if($supplier_new !== ''){
        $new_id = add_supplier($supplier_new);
        if($new_id) $supplier = (int)$new_id;
      } elseif($supplier_input !== '' && is_numeric($supplier_input)){
        $supplier = (int)$supplier_input;
      }

      if(add_stock_entry($p_id, $arrived, $issued, $date, $supplier, $remarks)){
        $session->msg('s','Stock entry recorded.');
        redirect('add_stock_entry.php', false);
      } else {
        $session->msg('d','Failed to record stock entry.');
        redirect('add_stock_entry.php', false);
      }
    } else {
      $session->msg('d', $errors);
      redirect('add_stock_entry.php', false);
    }
  }

  $products = join_product_table();
  $suppliers = find_all_suppliers();
  $selected_id = null;
  if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $selected_id = (int)$_GET['id'];
  }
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
          <span class="glyphicon glyphicon-th"></span>
          <span>Add Stock Entry</span>
         </strong>
        </div>
        <div class="panel-body">
          <form method="post" action="add_stock_entry.php">
            <div class="form-group">
              <label for="product-id">Product</label>
              <select name="product-id" class="form-control">
                <?php foreach($products as $p): ?>
                  <option value="<?php echo (int)$p['id']; ?>" <?php if($selected_id && $selected_id === (int)$p['id']) echo 'selected'; ?>><?php echo remove_junk($p['name']); ?> (In-stock: <?php echo (int)$p['quantity']; ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label for="arrived">Arrived (add to stock)</label>
              <input type="number" name="arrived" class="form-control" value="0" min="0">
            </div>
            <div class="form-group">
              <label for="issued">Issued (remove from stock)</label>
              <input type="number" name="issued" class="form-control" value="0" min="0">
            </div>
            <div class="form-group">
              <label for="supplier_id">Supplier</label>
              <select name="supplier_id" class="form-control">
                <option value="">-- None --</option>
                <?php foreach($suppliers as $s): ?>
                  <option value="<?php echo (int)$s['id']; ?>"><?php echo remove_junk($s['name']); ?></option>
                <?php endforeach; ?>
              </select>
              <small class="text-muted">Or add new supplier below</small>
            </div>
            <div class="form-group">
              <label for="supplier_new">New Supplier (optional)</label>
              <input type="text" name="supplier_new" class="form-control" placeholder="New supplier name">
            </div>
            <div class="form-group">
              <label for="remarks">Remarks</label>
              <input type="text" name="remarks" class="form-control" placeholder="Optional notes">
            </div>
            <div class="form-group">
              <label for="date">Date</label>
              <input type="text" name="date" class="form-control" placeholder="YYYY-MM-DD HH:MM:SS (optional)">
            </div>
            <button type="submit" name="add_stock" class="btn btn-primary">Record</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <?php if($selected_id): ?>
  <?php $history = find_stock_by_product($selected_id); ?>
  <div class="row">
    <div class="col-md-8">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
          <strong>
            <span class="glyphicon glyphicon-th-list"></span>
            <span>Recent Stock History</span>
          </strong>
        </div>
        <div class="panel-body">
          <?php if($history): ?>
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Date</th>
                <th>Arrived</th>
                <th>Issued</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($history as $h): ?>
              <tr>
                <td><?php echo read_date($h['date']); ?></td>
                <td><?php echo (int)$h['arrived']; ?></td>
                <td><?php echo (int)$h['issued']; ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php else: ?>
            <p class="text-muted">No stock history for this product.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
<?php include_once('layouts/footer.php'); ?>
