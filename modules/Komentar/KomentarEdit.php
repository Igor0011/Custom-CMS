<?php include '../../engine/sql.php';

$currentDirName = basename(__DIR__); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comment Edit</title>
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

        // Default values for a new comment
        $comment = [
            'username' => '',
            'title' => '',
            'role' => '',
            'comment' => '',
            'type' => '',
            'Active' => 1 // default Neaktivan
        ];

        // ---- LOAD COMMENT IF EDIT ----
        if ($id) {
            try {
                $stmt = $conn->prepare("SELECT * FROM cms_comments WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($row) {
                    $comment = $row;
                } else {
                    $errorMessage = "⚠️ Comment not found.";
                }
            } catch (Exception $e) {
                $errorMessage = "⚠️ Error: " . $e->getMessage();
            }
        }

        // ---- FORM SUBMIT ----
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {
                $username = $_POST['username'] ?? '';
                $title = $_POST['title'] ?? '';
                $role = $_POST['role'] ?? '';
                $comment_text = $_POST['comment'] ?? '';
                $type = $_POST['type'] ?? '';
                $active = isset($_POST['Active']) ? (int)$_POST['Active'] : 0; // 0 ili 1

                // ---- UPDATE ----
                if ($id) {
                    $sql = "UPDATE cms_comments SET
                        username = :username,
                        title = :title,
                        role = :role,
                        comment = :comment,
                        type = :type,
                        Active = :active
                    WHERE id = :id";

                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':username' => $username,
                        ':title' => $title,
                        ':role' => $role,
                        ':comment' => $comment_text,
                        ':type' => $type,
                        ':active' => $active,
                        ':id' => $id
                    ]);

                    echo "<script>window.location.href='" . $currentDirName . "View.php';</script>";
                    exit;
                }

                // ---- INSERT ----
                else {
                    $sql = "INSERT INTO cms_comments
                        (username, title, role, comment, type, Active, created_at)
                    VALUES
                        (:username, :title, :role, :comment, :type, :active, NOW())";

                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':username' => $username,
                        ':title' => $title,
                        ':role' => $role,
                        ':comment' => $comment_text,
                        ':type' => $type,
                        ':active' => $active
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
        <form class="universal-form" method="POST">

            <h3><?= $id ? "Edit Comment #$id" : "Add New Comment" ?></h3>

            <input type="text"
                name="username"
                placeholder="Ime korisnika..."
                value="<?= htmlspecialchars($comment['username']) ?>"
                required>

            <input type="text"
                name="title"
                placeholder="Tema..."
                value="<?= htmlspecialchars($comment['title']) ?>"
                required>

            <input type="text"
                name="role"
                placeholder="Uloga korisnika..."
                value="<?= htmlspecialchars($comment['role']) ?>"
                required>

            <textarea name="comment"
                placeholder="Komentar..."
                rows="5"><?= htmlspecialchars($comment['comment']) ?></textarea>

            <input type="text"
                name="type"
                placeholder="Tip (1, 2, 3)..."
                value="<?= htmlspecialchars($comment['type']) ?>">

            <!-- Active select 0/1 -->
            <select name="Active" placeholder="Komentar...">
                <option value="1" <?= ($comment['Active'] == 1) ? 'selected' : '' ?>>Vidljivo</option>
                <option value="0" <?= ($comment['Active'] == 0) ? 'selected' : '' ?>>Nevidljivo</option>
            </select>

            <button type="submit">
                <?= $id ? "Update Comment" : "Add Comment" ?>
            </button>

        </form>

    </main>

    <script>
        <?php include "../../script/custom.js"; ?>
    </script>

</body>

</html>