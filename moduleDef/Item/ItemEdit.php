<?php include '../../engine/sql.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <title>Admin Dashboard</title>
    <style>
        <?php include '../../css/style.css'; ?>
    </style>
</head>

<body>
    <?php include '../../inc/sidebar.php'; ?>
    <?php
    $currentDirName = basename(__DIR__);
    ?>
    <main>
    <?php include '../../inc/header.php'; ?>



        <?php
        $errorMessage = "";
        $successMessage = "";

        // 1) Proveri da li je ID prosleđen
        $id = isset($_GET['ID']) ? (int)$_GET['ID'] : null;
        // echo 123 . $id; exit;

        // 2) Ako je prosleđen, povuci podatke iz baze da popunimo formu
        $item = [
            'title' => '',
            'description' => '',
            'short_description' => '',
            'price' => '',
            'quantity' => 0,
            'status' => 'draft',
            'category' => '',
            'tags' => '',
            'image' => ''
        ];

        if ($id) {
            try {
                if (!isset($conn)) throw new Exception("Database connection not defined.");

                $stmt = $conn->prepare("SELECT * FROM cms_items WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($row) $item = $row;
                else $errorMessage = "⚠️ Item with ID $id not found.";
            } catch (Exception $e) {
                $errorMessage = "⚠️ Error: " . $e->getMessage();
            }
        }

        // 3) Ako je forma submitovana
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (!isset($conn)) throw new Exception("Database connection not defined.");

                // Preuzmi vrednosti iz forme
                $title = $_POST['title'] ?? '';
                $description = $_POST['description'] ?? '';
                $short_description = $_POST['short_description'] ?? '';
                $price = $_POST['price'] ?? null;
                $quantity = $_POST['quantity'] ?? 0;
                $status = $_POST['status'] ?? 'draft';
                $category = $_POST['category'] ?? '';
                $tags = $_POST['tags'] ?? '';

                // File upload
                $image_path = $item['image'] ?? null;
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $uploadDir = __DIR__ . '/uploads/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                    $fileName = basename($_FILES['image']['name']);
                    $targetFile = $uploadDir . $fileName;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                        $image_path = 'uploads/' . $fileName;
                    }
                }

                // --- 3a) UPDATE ako imamo ID ---
                if ($id) {
                    $sql = "UPDATE cms_items SET
                        title = :title,
                        description = :description,
                        short_description = :short_description,
                        price = :price,
                        quantity = :quantity,
                        status = :status,
                        category = :category,
                        tags = :tags,
                        image = :image
                    WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':title' => $title,
                        ':description' => $description,
                        ':short_description' => $short_description,
                        ':price' => $price,
                        ':quantity' => $quantity,
                        ':status' => $status,
                        ':category' => $category,
                        ':tags' => $tags,
                        ':image' => $image_path,
                        ':id' => $id
                    ]);
                    $successMessage = "✅ Item updated successfully!";
                }
                // --- 3b) INSERT ako nema ID ---
                else {
                    $sql = "INSERT INTO cms_items
                        (title, description, short_description, price, quantity, status, category, tags, image)
                    VALUES (:title, :description, :short_description, :price, :quantity, :status, :category, :tags, :image)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':title' => $title,
                        ':description' => $description,
                        ':short_description' => $short_description,
                        ':price' => $price,
                        ':quantity' => $quantity,
                        ':status' => $status,
                        ':category' => $category,
                        ':tags' => $tags,
                        ':image' => $image_path
                    ]);
                    $successMessage = "✅ Item added successfully!";
                }
            } catch (Exception $e) {
                $errorMessage = "⚠️ Error: " . $e->getMessage();
            }
        }
        ?>

        <!-- Greška / Success -->
        <?php if ($errorMessage): ?>
            <div style="color:#900; background:#ffe5e5; padding:10px; margin-bottom:10px; border-radius:5px;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>
        <?php if ($successMessage ): 
            
            
            // echo $pathToProject . '/modules/'. $currentDirName . '/' .$currentDirName . 'View.php' ;
            // header("Location: " . $pathToProject . '/modules/' . $currentDirName . '/' . $currentDirName . 'View.php');
            // exit;
            
            ?>
            <div style="color:#090; background:#e5ffe5; padding:10px; margin-bottom:10px; border-radius:5px;">
                <?= htmlspecialchars($successMessage) ?>
            </div>
        <?php endif; ?>

        <!-- Forma -->
        <form class="universal-form" method="POST" enctype="multipart/form-data">
            <h3><?= $id ? "Edit Item #$id" : "Add New Item" ?></h3>

            <input type="text" name="title" placeholder="Title" value="<?= htmlspecialchars($item['title']) ?>" required>
            <textarea name="description" placeholder="Description"><?= htmlspecialchars($item['description']) ?></textarea>
            <textarea name="short_description" placeholder="Short Description"><?= htmlspecialchars($item['short_description']) ?></textarea>
            <input type="number" step="0.01" value='0' name="price" placeholder="Price" value="<?= htmlspecialchars($item['price']) ?>">
            <input type="number" name="quantity" placeholder="Quantity" value="<?= htmlspecialchars($item['quantity']) ?>">

            <select name="status">
                <option value="draft" <?= $item['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= $item['status'] == 'published' ? 'selected' : '' ?>>Published</option>
                <option value="archived" <?= $item['status'] == 'archived' ? 'selected' : '' ?>>Archived</option>
            </select>

            <input type="text" name="category" placeholder="Category" value="<?= htmlspecialchars($item['category']) ?>">
            <input type="text" name="tags" placeholder="Tags" value="<?= htmlspecialchars($item['tags']) ?>">

            <?php if ($item['image']): ?>
                <div>
                    Current Image:<br>
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="" style="max-width:150px;">
                </div>
            <?php endif; ?>
            <input type="file" name="image">

            <button type="submit"><?= $id ? "Update Item" : "Add Item" ?></button>
            
        </form>


    </main>

    <script>
        <?php include "../../script/custom.js"; ?>
    </script>

</body>

</html>