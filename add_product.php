<?php
include("config/db.php");

/* Fetch Categories */
$catQuery = "SELECT category_id, category_name FROM categories";
$catResult = sqlsrv_query($conn, $catQuery);

if($catResult === false){
    die(print_r(sqlsrv_errors(), true));
}

/* Fetch Suppliers */
$supQuery = "SELECT supplier_id, supplier_name FROM suppliers";
$supResult = sqlsrv_query($conn, $supQuery);

if($supResult === false){
    die(print_r(sqlsrv_errors(), true));
}

/* Insert Product */
if (isset($_POST['submit'])) {

    $product_name = $_POST['product_name'];
    $category_id  = (int)$_POST['category_id'];
    $supplier_id  = (int)$_POST['supplier_id'];
    $price        = (float)$_POST['price'];

    $sql = "INSERT INTO products (product_name, category_id, supplier_id, price)
            VALUES (?, ?, ?, ?)";

    $params = array($product_name, $category_id, $supplier_id, $price);

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {
        echo "<script>alert('Product Added Successfully');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="form-container">
<h2>Add Product</h2>

<form method="POST">

<label>Product Name</label>
<input type="text" name="product_name" required>

<label>Category</label>
<select name="category_id" required>
    <option value="">Select Category</option>
    <?php while($row = sqlsrv_fetch_array($catResult, SQLSRV_FETCH_ASSOC)) { ?>
        <option value="<?php echo $row['category_id']; ?>">
            <?php echo $row['category_name']; ?>
        </option>
    <?php } ?>
</select>

<label>Supplier</label>
<select name="supplier_id" required>
    <option value="">Select Supplier</option>
    <?php while($row = sqlsrv_fetch_array($supResult, SQLSRV_FETCH_ASSOC)) { ?>
        <option value="<?php echo $row['supplier_id']; ?>">
            <?php echo $row['supplier_name']; ?>
        </option>
    <?php } ?>
</select>

<label>Price</label>
<input type="number" step="0.01" name="price" required>

<button type="submit" name="submit">Add Product</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>