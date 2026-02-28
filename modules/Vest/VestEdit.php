<?php include '../../engine/sql.php';

$currentDirName = basename(__DIR__); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News Edit</title>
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

$news = [
    'title' => '',
    'description' => '',
    'likes' => 0,
    'status' => 1,
    'image' => ''
];


// ---- LOAD NEWS IF EDIT ----
if ($id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM cms_news WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $news = $row;
        } else {
            $errorMessage = "⚠️ News not found.";
        }
    } catch (Exception $e) {
        $errorMessage = "⚠️ Error: " . $e->getMessage();
    }
}


// ---- FORM SUBMIT ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $likes = isset($_POST['likes']) ? (int)$_POST['likes'] : 0;
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 0;

        $image_path = $news['image'] ?? null;

        // ---- IMAGE UPLOAD ----
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . "_" . basename($_FILES['image']['name']);
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {

                // obriši staru sliku ako postoji
                if (!empty($news['image']) && file_exists(__DIR__ . '/' . $news['image'])) {
                    unlink(__DIR__ . '/' . $news['image']);
                }

                $image_path = 'uploads/' . $fileName;
            }
        }

        // ---- UPDATE ----
        if ($id) {

            $sql = "UPDATE cms_news SET
                title = :title,
                description = :description,
                likes = :likes,
                status = :status,
                image = :image
            WHERE id = :id";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':likes' => $likes,
                ':status' => $status,
                ':image' => $image_path,
                ':id' => $id
            ]);

            echo "<script>window.location.href='" . $currentDirName . "View.php';</script>";
            exit;
        }

        // ---- INSERT ----
        else {

            $sql = "INSERT INTO cms_news
                (title, description, likes, status, image)
            VALUES
                (:title, :description, :likes, :status, :image)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':likes' => $likes,
                ':status' => $status,
                ':image' => $image_path
            ]);

            echo "<script>window.location.href='" . $currentDirName . "View.php';</script>";
            exit;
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


<!-- FORM -->
<form class="universal-form" method="POST" enctype="multipart/form-data">

    <h3><?= $id ? "Edit News #$id" : "Add New News" ?></h3>

    <input type="text"
        name="title"
        placeholder="Title"
        value="<?= htmlspecialchars($news['title']) ?>"
        required>

    <textarea name="description"
        placeholder="Description"
        rows="5"><?= htmlspecialchars($news['description']) ?></textarea>

    <input type="number"
        name="likes"
        placeholder="Likes"
        value="<?= (int)$news['likes'] ?>">

    <select name="status">
        <option value="1" <?= $news['status'] == 1 ? 'selected' : '' ?>>Vidljivo</option>
        <option value="0" <?= $news['status'] == 0 ? 'selected' : '' ?>>Nevidljivo</option>
    </select>

    <?php if (!empty($news['image'])): ?>
        <div>
            Current Image:<br>
            <img src="<?= htmlspecialchars($news['image']) ?>" style="max-width:150px;">
        </div>
    <?php endif; ?>

    <input type="file" name="image">

    <button type="submit">
        <?= $id ? "Update News" : "Add News" ?>
    </button>

</form>

</main>

<script>
<?php include "../../script/custom.js"; ?>
</script>

</body>
</html>
