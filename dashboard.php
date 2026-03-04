<?php include("config/db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Inventory Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f4f4f4;
            text-align: center;
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 15px;
        }
        .menu {
            margin-top: 50px;
        }
        .menu a {
            display: block;
            width: 250px;
            margin: 15px auto;
            padding: 12px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .menu a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<h1>Relational Inventory Control System</h1>

<div class="header">
    Relational Inventory Control & Stock Tracking System
</div>

<div class="container">
    <div class="card">
        <a class="btn" href="add_product.php">Add Product</a>
        <a class="btn" href="view_product.php">View Products</a>
        <a class="btn" href="stock_in.php">Stock In</a>
        <a class="btn" href="stock_out.php">Stock Out</a>
    </div>
</div>
</body>
</html>