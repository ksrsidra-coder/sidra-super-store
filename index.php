<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "SIDRA1";
// Database Connection
$conn = mysqli\_connect($servername, $username, $password, $dbname);
if (!$conn) {
&#x20;   die("Connection Failed: " . mysqli\_connect\_error());
}
$message = "";
// Jab form submit ho
if (isset($\_POST\['submit'])) {

&#x20;   $product = mysqli\_real\_escape\_string($conn, $\_POST\['product']);

&#x20;   $color = mysqli\_real\_escape\_string($conn, $\_POST\['color']);



&#x20;   // Table name exact 'products' (lowercase)

&#x20;   $query = "INSERT INTO products (product, color) VALUES ('$product', '$color')";

&#x20;   $data = mysqli\_query($conn, $query);



&#x20;   if ($data) {

&#x20;       $message = "<div class='alert alert-success'>Data inserted successfully into database!</div>";

&#x20;   } else {

&#x20;       $message = "<div class='alert alert-danger'>Data not inserted. Error: " . mysqli\_error($conn) . "</div>";

&#x20;   }

}



// URL se product name fetch karna

$selected\_product = "";

if (isset($\_GET\['product'])) {

&#x20;   $selected\_product = $\_GET\['product'];

}


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Now - Sidra Super Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-danger text-white text-center">
                    <h2>ORDER NOW</h2>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>

                    <form action="shop.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Name</label>
                            <input type="text" name="product" class="form-control" value="<?php echo htmlspecialchars($selected\_product); ?>" required placeholder="Enter Product Name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Color</label>
                            <input type="text" name="color" class="form-control" required placeholder="Enter Color (e.g. Red, Black)">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-danger btn-lg">Submit Order</button>
                            <a href="index.html" class="btn btn-outline-secondary">Back to Shopping</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>