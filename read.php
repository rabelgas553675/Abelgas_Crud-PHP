<?php
require 'database.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaction List</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="page-header">
    <div class="eyebrow">PDO Transactions</div>
    <h1><em>All</em> Transactions</h1>
  </div>

  <div class="table-card">
    <div class="table-card-header">
      <h2>Transaction List</h2>
      <a href="index.php" class="btn btn-secondary">+ Add New</a>
    </div>

    <div class="table-wrapper">
      <?php if (count($rows) === 0): ?>
        <div class="empty-state">
          <div class="big-icon">🧾</div>
          <p>No transactions yet. <a href="index.php" class="btn-ghost">Add one now →</a></p>
        </div>
      <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Item</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
          <tr>
            <td class="td-id"><?= htmlspecialchars($row['id']) ?></td>
            <td class="td-item"><?= htmlspecialchars($row['item']) ?></td>
            <td class="td-price">₱<?= number_format($row['price'], 2) ?></td>
            <td class="td-qty"><?= htmlspecialchars($row['qty']) ?></td>
            <td class="td-total">₱<?= number_format($row['total'], 2) ?></td>
            <td>
              <div class="action-links">
                <a href="update.php?id=<?= $row['id'] ?>" class="action-edit">✏ Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="action-delete"
                   onclick="return confirm('Delete this record?')">✕ Delete</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>

</body>
</html>
