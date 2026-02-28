<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { display: flex; min-height: 100vh; background: #f5f6fa; color: #333; transition: margin-left 0.3s; }

    /* --- Sidebar --- */
    aside {
        width: 250px;
        background: #2f3640;
        color: #fff;
        display: flex;
        flex-direction: column;
        padding: 20px;
        transition: transform 0.3s ease;
    }
    aside h1 { font-size: 22px; margin-bottom: 30px; }
    aside a {
        color: #fff;
        text-decoration: none;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        transition: 0.2s;
    }
    aside a:hover { background: #40739e; }

    /* --- Main Content --- */
    main {
        flex: 1;
        padding: 30px;
        overflow-x: auto;
    }
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    header h2 { font-size: 26px; color: #2f3640; }
    header .search-profile { display: flex; gap: 15px; align-items: center; }
    header input[type="text"] {
        padding: 10px 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        width: 200px;
    }
    header .profile {
        background: #40739e;
        color: #fff;
        padding: 10px 15px;
        border-radius: 50px;
        cursor: pointer;
    }

    /* --- Hamburger Button --- */
    .hamburger {
        display: none;
        font-size: 28px;
        cursor: pointer;
        color: #2f3640;
    }

    /* --- Table --- */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }
    table th, table td { padding: 18px 15px; border-bottom: 1px solid #ddd; text-align: left; }
    table th { background: #dcdde1; font-weight: 600; }
    table td button { padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; margin-right: 5px; }
    table td .edit { background: #4cd137; color: #fff; }
    table td .delete { background: #e84118; color: #fff; }

    /* --- Form --- */
    form {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        max-width: 500px;
    }
    form h3 { margin-bottom: 20px; color: #2f3640; }
    form input, form select, form textarea { padding: 12px 15px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #ccc; width: 100%; }
    form button { padding: 12px 20px; border: none; border-radius: 8px; background: #40739e; color: #fff; cursor: pointer; transition: 0.2s; }
    form button:hover { background: #2f3640; }

    /* --- Responsive --- */
    @media(max-width: 900px) {
        body { margin-left: 0; }
        aside {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            transform: translateX(-100%);
            z-index: 1000;
        }
        aside.active { transform: translateX(0); }
        .hamburger { display: block; }
        main { padding: 20px; }
    }
</style>
</head>
<body>


<?php include 'inc/sidebar.php'; ?>

<main>
<?php include '../../inc/header.php'; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>John Doe</td>
                <td>john@example.com</td>
                <td>Admin</td>
                <td>
                    <button class="edit">Edit</button>
                    <button class="delete">Delete</button>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Jane Smith</td>
                <td>jane@example.com</td>
                <td>User</td>
                <td>
                    <button class="edit">Edit</button>
                    <button class="delete">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>

    <form>
        <h3>Add New User</h3>
        <input type="text" placeholder="Full Name" required>
        <input type="email" placeholder="Email" required>
        <select>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit">Add User</button>
    </form>
</main>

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
</script>

</body>
</html>
