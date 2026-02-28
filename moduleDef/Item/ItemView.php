<?php include '../../engine/sql.php'; ?>
<?php
// include '../../engine/sql.php';

$currentDirName = basename(__DIR__);
// ---- DELETE ITEM ----
if (isset($_GET['Delete'], $_GET['ID'])) {
    $id = (int)$_GET['ID']; // cast to int for safety

    if ($id > 0) {
        try {
            if (!isset($conn)) throw new Exception("Database connection not defined.");

            // Optional: Fetch item first if you want to delete associated image
            $stmt = $conn->prepare("SELECT image FROM cms_items WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($item) {
                // Delete image file if exists
                if (!empty($item['image']) && file_exists(__DIR__ . '/' . $item['image'])) {
                    unlink(__DIR__ . '/' . $item['image']);
                }

                // Delete item from DB
                $stmt = $conn->prepare("DELETE FROM cms_items WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
            }

            // Redirect back to ItemView after deletion
            header("Location: " . $currentDirName . "View.php?deleted=1");
            exit;
        } catch (Exception $e) {
            $errorMessage = "⚠️ Error deleting item: " . $e->getMessage();
        }
    }
}

// ---- OPTIONAL: Show success message ----
if (isset($_GET['deleted'])) {
    $successMessage = "✅ Item deleted successfully!";
}
?>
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
    // echo $currentDirName;

    ?>
    <main>
        
        <?php include '../../inc/header.php'; ?>
        <?php
        $rows = [];
        $errorMessage = null;

        // 1) Pokušaj query
        try {
            $sql = "SELECT 
                id AS col1,
                title AS col2,
                category AS col3,
                status AS col4
            FROM cms_items
            ORDER BY created_at DESC";

            // ovde pretpostavljamo da $conn već postoji
            if (!isset($conn)) {
                throw new Exception("Database connection is not defined.");
            }

            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            // hvata sve vrste grešaka
            $errorMessage = "⚠️ Something went wrong: " . $e->getMessage();
        }
        ?>

        <!-- 2) Prikaži grešku ako postoji -->
        <?php if ($errorMessage): ?>
            <div style="
                background:#ffe5e5;
                color:#900;
                padding:15px;
                border-radius:8px;
                margin-bottom:15px;
                border:1px solid #ffb3b3;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <!-- 3) Tabela -->
        <table class="universal-table">
            <thead>
                <tr>
                    <th>Column 1</th>
                    <th>Column 2</th>
                    <th>Column 3</th>
                    <th>Column 4</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($errorMessage): ?>
                    <tr>
                        <td colspan="5">Failed to load data.</td>
                    </tr>
                <?php elseif (empty($rows)): ?>
                    <tr>
                        <td colspan="5">No data found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td data-label="Column 1"><?= htmlspecialchars($row['col1']) ?></td>
                            <td data-label="Column 2"><?= htmlspecialchars($row['col2']) ?></td>
                            <td data-label="Column 3"><?= htmlspecialchars($row['col3']) ?></td>
                            <td data-label="Column 4"><?= htmlspecialchars($row['col4']) ?></td>
                            <td data-label="Actions">
                                <button class="edit" onclick="editInDatabase(<?= (int)$row['col1'] ?> , '<?= $pathToProject ?>' , '<?= $currentDirName ?>')">Edit</button>
                                <button class="delete" onclick="deleteInDatabase(<?= (int)$row['col1'] ?> , '<?= $pathToProject ?>' , '<?= $currentDirName ?>')">Delete</button>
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