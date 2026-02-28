<?php include '../../engine/sql.php'; ?>

<?php
$currentDirName = basename(__DIR__);

// ---------------- PAGINATION ----------------
$limit = 20;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

// ---------------- DELETE NEWS ----------------
if (isset($_GET['Delete'], $_GET['ID'])) {

    $id = (int)$_GET['ID'];

    if ($id > 0) {
        try {

            if (!isset($conn)) {
                throw new Exception("Database connection not defined.");
            }

            $stmt = $conn->prepare("SELECT image FROM cms_news WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $news = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($news) {

                if (!empty($news['image']) && file_exists(__DIR__ . '/' . $news['image'])) {
                    unlink(__DIR__ . '/' . $news['image']);
                }

                $stmt = $conn->prepare("DELETE FROM cms_news WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
            }

            header("Location: ".$currentDirName."View.php?page=".$page."&deleted=1");
            exit;

        } catch (Exception $e) {
            $errorMessage = "⚠️ Error deleting news: " . $e->getMessage();
        }
    }
}

// Success message
if (isset($_GET['deleted'])) {
    $successMessage = "✅ News deleted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News</title>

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
    $totalStmt = $conn->query("SELECT COUNT(*) FROM cms_news");
    $totalRows = $totalStmt->fetchColumn();
    $totalPages = ceil($totalRows / $limit);

    // ---- MAIN QUERY WITH PAGINATION ----
    $sql = "SELECT 
                id,
                title,
                likes,
                status,
                created_at
            FROM cms_news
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

<table class="universal-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Naslov</th>
            <th>Lajkovi</th>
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
            <td colspan="6">No news found.</td>
        </tr>

    <?php else: ?>

        <?php foreach ($rows as $row): ?>
            <tr>

                <td><?= (int)$row['id'] ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= (int)$row['likes'] ?></td>

                <td>
                    <?php if ($row['status'] == 1): ?>
                        <span style="color:green;font-weight:bold;">Vidljivo</span>
                    <?php else: ?>
                        <span style="color:red;font-weight:bold;">Nevidljivo</span>
                    <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($row['created_at']) ?></td>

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