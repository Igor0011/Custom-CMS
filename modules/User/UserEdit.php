<?php include '../../engine/sql.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Admin Dashboard - User</title>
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

        // 1) Get ID if editing
        $id = isset($_GET['ID']) ? (int)$_GET['ID'] : null;

        // 2) Default values
        $user = [
            'username' => '',
            'password' => ''
        ];

        // 3) Load existing user if ID is provided
        if ($id) {
            try {
                if (!isset($conn)) throw new Exception("Database connection not defined.");
                $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($row) $user = $row;
                else $errorMessage = "⚠️ User with ID $id not found.";
            } catch (Exception $e) {
                $errorMessage = "⚠️ Error: " . $e->getMessage();
            }
        }

        // 4) Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (!isset($conn)) throw new Exception("Database connection not defined.");
                $username = trim($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';

                if (!$username) throw new Exception("Username cannot be empty.");

                // --- Update existing user ---
                if ($id) {
                    if ($password) {
                        $hashed = password_hash($password, PASSWORD_DEFAULT);
                        $sql = "UPDATE users SET username = :username, password = :password WHERE id = :id";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([
                            ':username' => $username,
                            ':password' => $hashed,
                            ':id' => $id
                        ]);
                    } else {
                        // Update username only
                        $sql = "UPDATE users SET username = :username WHERE id = :id";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([
                            ':username' => $username,
                            ':id' => $id
                        ]);
                    }
                    $successMessage = "✅ User updated successfully!";
                    echo "<script>window.location.href='" . $currentDirName . "View.php';</script>";
                    exit;
                }
                // --- Insert new user ---
                else {
                    if (!$password) throw new Exception("Password is required for new user.");
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':username' => $username,
                        ':password' => $hashed
                    ]);
                    $successMessage = "✅ User added successfully!";
                    echo "<script>window.location.href='" . $currentDirName . "View.php';</script>";
                    exit;
                }
            } catch (Exception $e) {
                $errorMessage = "⚠️ Error: " . $e->getMessage();
            }
        }
        ?>

        <!-- Error / Success -->
        <?php if ($errorMessage): ?>
            <div style="color:#900; background:#ffe5e5; padding:10px; margin-bottom:10px; border-radius:5px;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>
        <?php if ($successMessage): ?>
            <div style="color:#090; background:#e5ffe5; padding:10px; margin-bottom:10px; border-radius:5px;">
                <?= htmlspecialchars($successMessage) ?>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form class="universal-form" method="POST">
            <h3><?= $id ? "Edit User #$id" : "Add New User" ?></h3>

            <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($user['username']) ?>" required>
            <input type="password" name="password" placeholder="<?= $id ? "Leave blank to keep current password" : "Password" ?>">

            <button type="submit"><?= $id ? "Update User" : "Add User" ?></button>
            <!-- <button type="reset">Reset</button> -->
        </form>

    </main>



<script>
<?php include "../../script/custom.js"; ?>
</script>

</body>

</html>