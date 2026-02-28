<?php include '../../engine/sql.php'; ?>

<?php
$currentDirName = basename(__DIR__);

// ---------------- PAGINATION ----------------
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// ---------------- DELETE COMMENT ----------------
if (isset($_GET['Delete'], $_GET['ID'])) {

    $id = (int)$_GET['ID'];

    if ($id > 0) {
        try {

            if (!isset($conn)) {
                throw new Exception("Database connection not defined.");
            }

            $stmt = $conn->prepare("DELETE FROM cms_comments WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);

            header("Location: " . $currentDirName . "View.php?page=".$page."&deleted=1");
            exit;
        } catch (Exception $e) {
            $errorMessage = "⚠️ Error deleting comment: " . $e->getMessage();
        }
    }
}

// Success message
if (isset($_GET['deleted'])) {
    $successMessage = "✅ Comment deleted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comments</title>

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

    // ---- TOTAL ROWS ----
    $totalStmt = $conn->query("SELECT COUNT(*) FROM cms_comments");
    $totalRows = $totalStmt->fetchColumn();
    $totalPages = ceil($totalRows / $limit);

    // ---- MAIN QUERY WITH PAGINATION ----
    $sql = "SELECT 
                id,
                username,
                title,
                role,
                comment,
                type,
                Active,
                created_at
            FROM cms_comments
            ORDER BY created_at DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $errorMessage = "⚠️ Something went wrong: " . $e->getMessage();
}
?>

<?php if (!empty($successMessage)): ?>
    <?= '<script> console.log("'. htmlspecialchars($successMessage) .'")</script>' ?>
<?php endif; ?>

<?php if ($errorMessage): ?>
    <?= '<script> console.log("'. htmlspecialchars($errorMessage) .'")</script>' ?>
<?php endif; ?>

<table class="universal-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Title</th>
            <th>Role</th>
            <th>Comment</th>
            <th>Type</th>
            <th>Kreiran</th>
            <th>Status</th>
            <th>Akcije</th>
        </tr>
    </thead>
    <tbody>

        <?php if ($errorMessage): ?>
            <tr>
                <td colspan="9">Failed to load data.</td>
            </tr>

        <?php elseif (empty($rows)): ?>
            <tr>
                <td colspan="9">No comments found.</td>
            </tr>

        <?php else: ?>

            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= (int)$row['id'] ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['role']) ?></td>
                    <td><?= htmlspecialchars($row['comment']) ?></td>
                    <td><?= htmlspecialchars($row['type']) ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                    <td>
                        <?php if ($row['Active'] == 1): ?>
                            <span style="color:green;font-weight:bold;">Vidljivo</span>
                        <?php else: ?>
                            <span style="color:red;font-weight:bold;">Nevidljivo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="edit"
                            onclick="window.location.href='<?= $currentDirName ?>Edit.php?ID=<?= (int)$row['id'] ?>'">
                            Izmeni
                        </button>
                        <button class="delete"
                            onclick="deleteInDatabase(<?= (int)$row['id'] ?>, '<?= $pathToProject ?>', '<?= $currentDirName ?>')">
                            Izbrisi
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php endif; ?>

    </tbody>
</table>

<!-- PAGINATION LINKS -->
<div style="margin-top:20px;">
<?php if ($totalPages > 1): ?>

    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">« Prethodna</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <?php if ($i == $page): ?>
            <strong style="margin:0 5px;"><?= $i ?></strong>
        <?php else: ?>
            <a style="margin:0 5px;" href="?page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>">Sledeća »</a>
    <?php endif; ?>

<?php endif; ?>
</div>

</main>

<script>
    <?php include "../../script/custom.js"; ?>
</script>

</body>
</html>