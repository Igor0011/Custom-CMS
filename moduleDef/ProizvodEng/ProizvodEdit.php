<?php include '../../engine/sql.php';

$currentDirName = basename(__DIR__); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Edit</title>
    <style>
        <?php include '../../css/style.css'; ?>
    </style>
</head>

<body>

    <?php include '../../inc/sidebar.php'; ?>

    <main>

        <?php include '../../inc/header.php'; ?>

        <?php
        $errorMessage = "";
        $successMessage = "";

        $id = isset($_GET['ID']) ? (int)$_GET['ID'] : null;

        $product = [
            'name' => '',
            'price' => '',
            'description' => '',
            'is_active' => 1,
            'image' => ''
        ];


        // ---- LOAD PRODUCT IF EDIT ----
        if ($id) {
            try {
                $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($row) {
                    $product = $row;
                } else {
                    $errorMessage = "⚠️ Product not found.";
                }
            } catch (Exception $e) {
                $errorMessage = "⚠️ Error: " . $e->getMessage();
            }
        }


        // ---- FORM SUBMIT ----
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                $name = $_POST['name'] ?? '';
                $price = $_POST['price'] ?? 0;
                $description = $_POST['description'] ?? '';
                $is_active = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 0;


                $image_path = $product['image'] ?? null;

                // ---- IMAGE UPLOAD ----
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

                    $uploadDir = __DIR__ . '/uploads/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    $fileName = time() . "_" . basename($_FILES['image']['name']);
                    $targetFile = $uploadDir . $fileName;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                        $image_path = 'uploads/' . $fileName;
                    }
                }

                // ---- UPDATE ----
                if ($id) {

                    $sql = "UPDATE products SET
                        name = :name,
                        price = :price,
                        description = :description,
                        is_active = :is_active,
                        image = :image
                    WHERE id = :id";

                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':name' => $name,
                        ':price' => $price,
                        ':description' => $description,
                        ':is_active' => $is_active,
                        ':image' => $image_path,
                        ':id' => $id
                    ]);

                    $successMessage = "✅ Product updated successfully!";
                    echo "<script>window.location.href='" . $currentDirName . "View.php';</script>";
                    exit;

                    // header("Location: ".$currentDirName."View.php");
                    // exit;
                }
                // ---- INSERT ----
                else {

                    $sql = "INSERT INTO products
                        (name, price, description, is_active, image)
                    VALUES
                        (:name, :price, :description, :is_active, :image)";

                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':name' => $name,
                        ':price' => $price,
                        ':description' => $description,
                        ':is_active' => $is_active,
                        ':image' => $image_path
                    ]);

                    $successMessage = "✅ Product added successfully!";
                }
            } catch (Exception $e) {
                $errorMessage = "⚠️ Error: " . $e->getMessage();
            }
        }
        ?>

        <!-- MESSAGES -->
        <?php if ($errorMessage): ?>
            <div style="background:#ffe5e5;color:#900;padding:10px;margin-bottom:10px;border-radius:6px;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <?php if ($successMessage): ?>
            <div style="background:#e5ffe5;color:#090;padding:10px;margin-bottom:10px;border-radius:6px;">
                <?= htmlspecialchars($successMessage) ?>
            </div>
        <?php endif; ?>


        <!-- FORM -->
        <form class="universal-form" method="POST" enctype="multipart/form-data">

            <h3><?= $id ? "Edit Product #$id" : "Add New Product" ?></h3>

            <input type="text"
                name="name"
                placeholder="Product Name"
                value="<?= htmlspecialchars($product['name']) ?>"
                required>

            <input type="number"
                step="0.01"
                name="price"
                placeholder="Price"
                value="<?= htmlspecialchars($product['price']) ?>"
                required>

            <textarea name="description"
                placeholder="Description"><?= htmlspecialchars($product['description']) ?></textarea>



            <select name="is_active">
                <option value="1" <?= $product['is_active'] == 1 ? 'selected' : '' ?>>Aktivan</option>
                <option value="0" <?= $product['is_active'] == 0 ? 'selected' : '' ?>>Neaktivan</option>
            </select>


            <?php if (!empty($product['image'])): ?>
                <div>
                    Current Image:<br>
                    <img src="<?= htmlspecialchars($product['image']) ?>" style="max-width:150px;">
                </div>
            <?php endif; ?>

            <input type="file" name="image">

            <button type="submit">
                <?= $id ? "Update Product" : "Add Product" ?>
            </button>

        </form>

    </main>

    <script>
        <?php include "../../script/custom.js"; ?>
    </script>

</body>

</html>