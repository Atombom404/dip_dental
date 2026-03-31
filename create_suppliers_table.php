<?php
/**
 * One-time migration script to create `suppliers` table and add `supplier_id` column
 * Run once from browser or CLI: http://yourhost/create_suppliers_table.php
 */
require_once('includes/load.php');
global $db;

$sql1 = "CREATE TABLE IF NOT EXISTS suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(191) NOT NULL,
  contact VARCHAR(191) DEFAULT NULL,
  notes TEXT DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$db->query($sql1);

// add supplier_id to stock_entries if not exists
$res = $db->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'stock_entries' AND COLUMN_NAME = 'supplier_id'");
if($db->num_rows($res) == 0){
  $db->query("ALTER TABLE stock_entries ADD COLUMN supplier_id INT NULL AFTER supplier_name");
}

echo "Migration complete. Suppliers table ensured and supplier_id column added if missing.";
