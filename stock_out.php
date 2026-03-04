<?php
include("config/db.php");

// Fetch products
$productQuery = "SELECT * FROM products";
$productResult = sqlsrv_query($conn, $productQuery);

if (isset($_POST['submit'])) {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Check current stock
    $checkQuery = "SELECT quantity FROM products WHERE product_id = ?";
    $checkStmt = sqlsrv_query($conn, $checkQuery, array($product_id));
    $row = sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC);

    if ($row['quantity'] >= $quantity) {

        // Insert transaction
        $insertQuery = "INSERT INTO stock_transactions (product_id, type, quantity)
                        VALUES (?, 'OUT', ?)";
        $params1 = array($product_id, $quantity);
        $stmt1 = sqlsrv_query($conn, $insertQuery, $params1);

        // Update quantity
        $updateQuery = "UPDATE products
                        SET quantity = quantity - ?
                        WHERE product_id = ?";
        $params2 = array($quantity, $product_id);
        $stmt2 = sqlsrv_query($conn, $updateQuery, $params2);

        if ($stmt1 && $stmt2) {
            echo "<script>alert('Stock Removed Successfully');</script>";
        } else {
            echo "Error removing stock";
        }

    } else {
        echo "<script>alert('Not enough stock available!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Stock Out</title>
</head>
<body>

<h2>Stock Out (Remove Quantity)</h2>

<form method="POST">
    Select Product:<br>
    <select name="product_id" required>
        <option value="">Select Product</option>
        <?php while ($row = sqlsrv_fetch_array($productResult, SQLSRV_FETCH_ASSOC)) { ?>
            <option value="<?php echo $row['product_id']; ?>">
                <?php echo $row['product_name']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    Quantity:<br>
    <input type="number" name="quantity" required><br><br>

    <input type="submit" name="submit" value="Remove Stock">
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>