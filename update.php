<?php
require 'database.php';
require 'functions.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) { die("Record not found."); }

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item  = trim($_POST['item']);
    $price = $_POST['price'];
    $qty   = $_POST['qty'];

    if (!validateNumber($price) || !validateNumber($qty)) {
        $error = "Price and Quantity must be non-negative numbers.";
    } else {
        $total = computeTotal($price, $qty);
        $sql   = "UPDATE transactions SET item=:item, price=:price, qty=:qty, total=:total WHERE id=:id";
        $stmt  = $pdo->prepare($sql);
        $stmt->execute([':item' => $item, ':price' => $price, ':qty' => $qty, ':total' => $total, ':id' => $id]);
        header("Location: read.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Transaction</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="page-header">
    <div class="eyebrow">PDO Transactions</div>
    <h1><em>Edit</em> Record #<?= htmlspecialchars($id) ?></h1>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="icon">✏️</div>
      <h2>Update Transaction</h2>
    </div>
    <div class="card-body">

      <?php if ($error): ?>
        <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">

        <div class="form-group">
          <label for="item">Item Name</label>
          <input type="text" id="item" name="item"
                 value="<?= htmlspecialchars($data['item']) ?>" required>
        </div>

        <div class="form-group">
          <label for="price">Price (₱)</label>
          <input type="number" id="price" name="price" step="0.01" min="0"
                 value="<?= htmlspecialchars($data['price']) ?>" required>
        </div>

        <div class="form-group">
          <label for="qty">Quantity</label>
          <input type="number" id="qty" name="qty" min="0"
                 value="<?= htmlspecialchars($data['qty']) ?>" required>
        </div>

        <hr class="form-divider">

        <div style="display: flex; gap: 12px;">
          <button type="submit" class="btn btn-primary" style="flex: 1;">
            ✦ Update Transaction
          </button>
          <a href="read.php" class="btn btn-secondary">Cancel</a>
        </div>

      </form>
    </div>
  </div>

</body>
</html>
