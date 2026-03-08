<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? null;
if (!$id) redirect("read.php");

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    if (validateNumber($price) && validateNumber($qty)) {
        $total = computeTotal($price, $qty);
        $sql = "UPDATE transactions SET item=:item, price=:price, qty=:qty, total=:total WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':item'=>$item, ':price'=>$price, ':qty'=>$qty, ':total'=>$total, ':id'=>$id]);
        redirect("read.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Transaction</h2>
        <form method="post">
            <input type="text" name="item" value="<?= $data['item'] ?>" required>
            <input type="number" step="0.01" name="price" value="<?= $data['price'] ?>" required>
            <input type="number" name="qty" value="<?= $data['qty'] ?>" required>
            <button type="submit" class="btn-save">Update</button>
        </form>
    </div>
</body>
</html>