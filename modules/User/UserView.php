<?php include '../../engine/sql.php'; ?>

<?php

// ---- DELETE USER ----
if (isset($_GET['Delete'], $_GET['ID'])) {
    $id = (int)$_GET['ID']; // cast to integer for safety

    if ($id > 0) {
        try {
            if (!isset($conn)) throw new Exception("Database connection not defined.");

            // Optional: Prevent deleting yourself if logged in
            session_start();
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id) {
                throw new Exception("You cannot delete your own account.");
            }

            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);

            // Redirect back to the user list after delete
            header("Location: UserView.php?deleted=1");
            exit;
        } catch (Exception $e) {
            $errorMessage = "⚠️ Error deleting user: " . $e->getMessage();
        }
    }
}

// ---- OPTIONAL: Show success message ----
if (isset($_GET['deleted'])) {
    $successMessage = "✅ User deleted successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Admin Dashboard - Users</title>
    <style>
        <?php include '../../css/style.css'; ?>
    </style>
</head>

<body>

    <?php include '../../inc/sidebar.php'; ?>

    <main>

        <?php
        $currentDirName = 'User';
        include '../../inc/header.php'; ?>

        <?php
        $rows = [];
        $errorMessage = null;

        try {
            if (!isset($conn)) throw new Exception("Database connection not defined.");

            // Query users
            $sql = "
                SELECT 
                    id AS col1,
                    username AS col2,
                    created_at AS col3
                FROM users
                ORDER BY created_at DESC
            ";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $errorMessage = "⚠️ Something went wrong: " . $e->getMessage();
        }
        ?>

        <?php if ($errorMessage): ?>
            <div style="background:#ffe5e5;color:#900;padding:15px;border-radius:8px;margin-bottom:15px;border:1px solid #ffb3b3;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <table class="universal-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($errorMessage): ?>
                    <tr>
                        <td colspan="4">Failed to load data.</td>
                    </tr>
                <?php elseif (empty($rows)): ?>
                    <tr>
                        <td colspan="4">No users found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td data-label="ID"><?= htmlspecialchars($row['col1']) ?></td>
                            <td data-label="Username"><?= htmlspecialchars($row['col2']) ?></td>
                            <td data-label="Created At"><?= htmlspecialchars($row['col3']) ?></td>
                            <td data-label="Actions">
                                <button class="edit" onclick="window.location.href='<?= $currentDirName ?>Edit.php?ID=<?= (int)$row['col1'] ?>'">Edit</button>
                                <button class="delete" onclick="deleteInDatabase(<?= (int)$row['col1'] ?>, '<?= $pathToProject ?>', '<?= $currentDirName ?>')">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <script>
            <?php include "../../script/custom.js"; ?>
        </script>
    </main>

</body>

</html>