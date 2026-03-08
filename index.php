<!DOCTYPE html>
<html>
<head>
    <title>Add Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Add Transaction</h2>
        <form method="POST" action="create.php">
            <label>Item Name:</label>
            <input type="text" name="item" required>
            
            <label>Price:</label>
            <input type="number" step="0.01" name="price" required>
            
            <label>Quantity:</label>
            <input type="number" name="qty" required>
            
            <button type="submit" class="btn-save">Save Transaction</button>
        </form>
        <br>
        <a href="read.php">View All Transactions</a>
    </div>
</body>
</html>