<?php include '../../engine/sql.php';

$currentDirName = basename(__DIR__); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HR Consultation Edit</title>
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

        // Default values
        $reservation = [
            'full_name' => '',
            'email' => '',
            'phone' => '',
            'preferred_date' => '',
            'preferred_time' => '',
            'message' => '',
            'status' => 'pending',
            'Active' => 1
        ];

        // ---- LOAD IF EDIT ----
        if ($id) {
            try {
                $stmt = $conn->prepare("SELECT * FROM cms_hr_consultations WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($row) {
                    $reservation = $row;
                } else {
                    $errorMessage = "Reservation not found.";
                }
            } catch (Exception $e) {
                $errorMessage = "Error: " . $e->getMessage();
            }
        }

        // ---- FORM SUBMIT ----
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                $full_name = $_POST['full_name'] ?? '';
                $email = $_POST['email'] ?? '';
                $phone = $_POST['phone'] ?? '';
                $preferred_date = $_POST['preferred_date'] ?? '';
                $preferred_time = $_POST['preferred_time'] ?? '';
                $message = $_POST['message'] ?? '';
                $status = $_POST['status'] ?? 'pending';
                $active = isset($_POST['Active']) ? (int)$_POST['Active'] : 0;

                // ---- UPDATE ----
                if ($id) {

                    $sql = "UPDATE cms_hr_consultations SET
                        full_name = :full_name,
                        email = :email,
                        phone = :phone,
                        preferred_date = :preferred_date,
                        preferred_time = :preferred_time,
                        message = :message,
                        status = :status,
                        Active = :active
                    WHERE id = :id";

                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':full_name' => $full_name,
                        ':email' => $email,
                        ':phone' => $phone,
                        ':preferred_date' => $preferred_date,
                        ':preferred_time' => $preferred_time,
                        ':message' => $message,
                        ':status' => $status,
                        ':active' => $active,
                        ':id' => $id
                    ]);
                }

                // ---- INSERT ----
                else {

                    $sql = "INSERT INTO cms_hr_consultations
                        (full_name, email, phone, preferred_date, preferred_time, message, status, Active, created_at)
                    VALUES
                        (:full_name, :email, :phone, :preferred_date, :preferred_time, :message, :status, :active, NOW())";

                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':full_name' => $full_name,
                        ':email' => $email,
                        ':phone' => $phone,
                        ':preferred_date' => $preferred_date,
                        ':preferred_time' => $preferred_time,
                        ':message' => $message,
                        ':status' => $status,
                        ':active' => $active
                    ]);
                }

                echo "<script>window.location.href='" . $currentDirName . "View.php';</script>";
                exit;
            } catch (Exception $e) {
                $errorMessage = "Error: " . $e->getMessage();
            }
        }
        ?>

        <!-- ERROR MESSAGE -->
        <?php if ($errorMessage): ?>
            <div style="background:#ffe5e5;color:#900;padding:10px;margin-bottom:10px;border-radius:6px;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form class="universal-form" method="POST">

            <h3><?= $id ? "Edit Reservation #$id" : "Add New Reservation" ?></h3>

            <input type="text"
                name="full_name"
                placeholder="Full name..."
                value="<?= htmlspecialchars($reservation['full_name']) ?>"
                required>

            <input type="email"
                name="email"
                placeholder="Email..."
                value="<?= htmlspecialchars($reservation['email']) ?>"
                required>

            <input type="text"
                name="phone"
                placeholder="Phone..."
                value="<?= htmlspecialchars($reservation['phone']) ?>">
            <label for="preferred_date">preferred date</label>
            <input type="date"
                name="preferred_date"
                value="<?= htmlspecialchars($reservation['preferred_date']) ?>"
                required>
            <label for="preferred_time">preferred time</label>
            <input type="time"
                name="preferred_time"
                value="<?= htmlspecialchars($reservation['preferred_time']) ?>"
                required>

            <textarea name="message"
                placeholder="Message..."
                rows="4"><?= htmlspecialchars($reservation['message']) ?></textarea>

            <!-- STATUS -->
            <select name="status">
                <option value="pending" <?= ($reservation['status'] === 'pending') ? 'selected' : '' ?>>Na čekanju</option>
                <option value="approved" <?= ($reservation['status'] === 'approved') ? 'selected' : '' ?>>Odobreno</option>
                <option value="rejected" <?= ($reservation['status'] === 'rejected') ? 'selected' : '' ?>>Odbijeno</option>
            </select>

            <!-- ACTIVE -->
            <select name="Active">
                <option value="1" <?= ($reservation['Active'] == 1) ? 'selected' : '' ?>>Vidljivo</option>
                <option value="0" <?= ($reservation['Active'] == 0) ? 'selected' : '' ?>>Nevidljivo</option>
            </select>

            <button type="submit">
                <?= $id ? "Update Reservation" : "Add Reservation" ?>
            </button>

        </form>

    </main>

    <script>
        <?php include "../../script/custom.js"; ?>
    </script>

</body>

</html>