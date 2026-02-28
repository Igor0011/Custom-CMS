<?php include '../../engine/sql.php'; ?>

<?php
$currentDirName = basename(__DIR__);

// ---- DELETE PRODUCT ----
if (isset($_GET['Delete'], $_GET['ID'])) {

    $id = (int)$_GET['ID'];

    if ($id > 0) {
        try {

            if (!isset($conn)) {
                throw new Exception("Database connection not defined.");
            }

            // Uzmi sliku ako postoji
            $stmt = $conn->prepare("SELECT image FROM products WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {

                // Obriši sliku ako postoji
                if (!empty($product['image']) && file_exists(__DIR__ . '/' . $product['image'])) {
                    unlink(__DIR__ . '/' . $product['image']);
                }

                // Obriši iz baze
                $stmt = $conn->prepare("DELETE FROM products WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
            }

            header("Location: ".$currentDirName."View.php?deleted=1");
            exit;

        } catch (Exception $e) {
            $errorMessage = "⚠️ Error deleting product: " . $e->getMessage();
        }
    }
}

// Success message
if (isset($_GET['deleted'])) {
    $successMessage = "✅ Product deleted successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Products</title>

    <style>
        <?php include '../../css/style.css'; ?>
    </style>
</head>

<body>

<?php include '../../inc/sidebar.php'; ?>

<main>

<?php include '../../inc/header.php'; ?>

<?php
$rows = [];
$errorMessage = null;

try {

    if (!isset($conn)) {
        throw new Exception("Database connection is not defined.");
    }

    $sql = "SELECT 
                id,
                name,
                price,
                is_active,
                created_at
            FROM products
            ORDER BY created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $errorMessage = "⚠️ Something went wrong: " . $e->getMessage();
}
?>

<?php if (!empty($successMessage)): ?>
    <!-- <div style="background:#e6ffed;color:#0a662e;padding:15px;border-radius:8px;margin-bottom:15px;"> -->
         <?= '<script> console.log("'. htmlspecialchars($successMessage) .'")</script>' ?>
    <!-- </div> -->
<?php endif; ?>

<?php if ($errorMessage): ?>
    <!-- <div style="background:#ffe5e5;color:#900;padding:15px;border-radius:8px;margin-bottom:15px;"> -->
         <?= '<script> console.log("'. htmlspecialchars($successMessage) .'")</script>' ?>
    <!-- </div> -->
<?php endif; ?>

<table class="universal-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Naziv</th>
            <th>Cena</th>
            <th>Status</th>
            <th>Kreiran</th>
            <th>Akcije</th>
        </tr>
    </thead>
    <tbody>

    <?php if ($errorMessage): ?>
        <tr>
            <td colspan="6">Failed to load data.</td>
        </tr>

    <?php elseif (empty($rows)): ?>
        <tr>
            <td colspan="6">No products found.</td>
        </tr>

    <?php else: ?>

        <?php foreach ($rows as $row): ?>
            <tr>

                <td><?= (int)$row['id'] ?></td>

                <td><?= htmlspecialchars($row['name']) ?></td>

                <td>
                    <?= number_format($row['price'], 2) ?> €
                </td>

                <td>
                    <?php if ($row['is_active']): ?>
                        <span style="color:green;font-weight:bold;">Aktivan</span>
                    <?php else: ?>
                        <span style="color:red;font-weight:bold;">Neaktivan</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['created_at']) ?>
                </td>

                <td>
                    <button class="edit"
                        onclick="editInDatabase(<?= (int)$row['id'] ?>, '<?= $pathToProject ?>' , '<?= $currentDirName ?>')">
                        Izmeni
                    </button>

                    <button class="delete"
                        onclick="deleteInDatabase(<?= (int)$row['id'] ?>, '<?= $pathToProject ?>' , '<?= $currentDirName ?>')">
                        Izbrisi
                    </button>
                </td>

            </tr>
        <?php endforeach; ?>

    <?php endif; ?>

    </tbody>
</table>

</main>

<script>
<?php include "../../script/custom.js"; ?>
</script>

</body>
</html>
