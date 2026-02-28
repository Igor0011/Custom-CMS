<?php include 'engine/sql.php'; ?>
<?php include 'inc/sidebar.php'; ?>

<?php
// session_start();
// print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <title>Admin Dashboard</title>
    <style>
        <?php include 'css/style.css'; ?>
    </style>
</head>

<body>

    <div id="main-content">

        <?php
        $currentDirName = "DashBoard";
        include 'inc/header.php'; ?>




        <?php
        function getAllTables(PDO $conn): array
        {
            try {
                $sql = "
                    SELECT table_name 
                    FROM information_schema.tables 
                    WHERE table_schema = DATABASE()
                ";

                $stmt = $conn->query($sql);

                return $stmt->fetchAll(PDO::FETCH_COLUMN);
            } catch (Exception $e) {
                return [];
            }
        }

        function getRowCount(PDO $conn, string $tableName): int
        {
            try {
                // Basic validation (only letters, numbers, underscore)
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                    throw new Exception("Invalid table name.");
                }

                $sql = "SELECT COUNT(*) as total FROM `$tableName`";
                $stmt = $conn->prepare($sql);
                $stmt->execute();

                return (int) $stmt->fetchColumn();
            } catch (Exception $e) {
                // Optional: log error instead of echo
                return 0;
            }
        }
        ?>



        <!-- Dashboard cards -->
        <div class="grid">
            <?php /*
            $tables = getAllTables($conn);

            foreach ($tables as $table) { ?>
                <div class="card">
                    <h3><?= $table ?></h3>
                    <p><?= getRowCount($conn, $table) ?></p>
                </div>
            <?php
            }
            */
            ?>
            <div class="card">
                <h3>Total Users</h3>
                <p><?= getRowCount($conn, 'users') ?></p>
            </div>
            <div class="card">
                <h3>Active Posts</h3>
                <p><?= getRowCount($conn, 'cms_news') ?></p>
            </div>
            <div class="card">
                <h3>New Comments</h3>
                <p><?= getRowCount($conn, 'cms_comments') ?></p>
            </div>
            <div class="card">
                <h3>Pending Tasks</h3>
                <p><?= getRowCount($conn, 'cms_hr_consultations') ?></p>
            </div>
        </div>
        <?php /*
        <div id="TableDiv">
            <!-- Recent Users Table -->
            <h3>Recent Data</h3><br>
            <!-- UNIVERSAL TABLE -->
            <?php
            $rows = [];
            $errorMessage = null;

            // 1) Pokušaj query
            try {
                $sql = "
                    SELECT 
                        id AS col1,
                        title AS col2,
                        category AS col3,
                        status AS col4
                    FROM cms_items
                    ORDER BY created_at DESC
                    ";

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
                    border:1px solid #ffb3b3;
                    ">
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
                                    <button class="edit" onclick="editItem(<?= (int)$row['col1'] ?>)">Edit</button>
                                    <button class="delete" onclick="deleteItem(<?= (int)$row['col1'] ?>)">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <script>
                function editItem(id) {
                    // alert("Edit item with ID: " + id);
                    window.location.href = "<?= $pathToProject ?>/modules/Item/ItemEdit.php?ID=" + id;
                }

                function deleteItem(id) {
                    if (confirm("Are you sure you want to delete item ID: " + id + "?")) {
                        alert("Delete item: " + id);
                    }
                }
            </script>
        </div>
        */ ?>


    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const hamburger = document.getElementById('hamburger');

        hamburger.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
        const activePanel = document.getElementById('ActivePanel');
        activePanel.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });


        const profileBtn = document.getElementById('profileBtn');
        const profileMenu = document.getElementById('profileMenu');

        // Toggle dropdown
        profileBtn.addEventListener('click', () => {
            profileMenu.style.display = profileMenu.style.display === 'block' ? 'none' : 'block';
        });

        // Close dropdown if click outside
        window.addEventListener('click', (e) => {
            if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
                profileMenu.style.display = 'none';
            }
        });
    </script>

</body>

</html>