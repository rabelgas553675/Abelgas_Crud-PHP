</html><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Transaction</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="page-header">
    <div class="eyebrow">PDO Transactions</div>
    <h1>Add a <em>New</em> Record</h1>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="icon">📦</div>
      <h2>Transaction Details</h2>
    </div>
    <div class="card-body">
      <form method="post" action="create.php">

        <div class="form-group">
          <label for="item">Item Name</label>
          <input type="text" id="item" name="item" placeholder="Item name" required>
        </div>

        <div class="form-group">
          <label for="price">Price (₱)</label>
          <input type="number" id="price" name="price" step="0.01" min="0" placeholder="0.00" required>
        </div>

        <div class="form-group">
          <label for="qty">Quantity</label>
          <input type="number" id="qty" name="qty" min="0" placeholder="1" required>
        </div>

        <hr class="form-divider">

        <button type="submit" class="btn btn-primary">
          ✦ Save Transaction
        </button>

      </form>
    </div>
  </div>

  <div style="text-align:center; margin-top: 16px;">
    <a href="read.php" class="btn btn-secondary">← View All Transactions</a>
  </div>

</body>
</html>
