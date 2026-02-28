<aside id="sidebar">
    <h1 id="ActivePanel">Admin Panel</h1>
    <a href="<?= $pathToProject ?>">🏠 Dashboard</a>

    <a href="<?= $pathToProject. '/modules/User/UserView.php' ?>">👨🏻‍💼 User</a>

    <?php
    // Putanja do foldera koje želiš da prikazuješ
    $dir = __DIR__ . '/../modules'; // recimo folder 'modules' pored sidebar.php

    if (is_dir($dir)) {

        $folders = array_filter(scandir($dir), function ($item) use ($dir) {
            return $item !== '.' && $item !== '..' && is_dir($dir . '/' . $item);
        });
    
        // Custom priority order
        $priority = ['Vest', 'Komentar', 'Rezervacija'];
    
        usort($folders, function ($a, $b) use ($priority) {
    
            $posA = array_search($a, $priority);
            $posB = array_search($b, $priority);
    
            // If both are in priority list
            if ($posA !== false && $posB !== false) {
                return $posA - $posB;
            }
    
            // If only A is priority
            if ($posA !== false) return -1;
    
            // If only B is priority
            if ($posB !== false) return 1;
    
            // Otherwise alphabetical
            return strcmp($a, $b);
        });
    
        foreach ($folders as $folder) {
            $folderName = ucfirst($folder);
    
            if ($folderName != 'User') {
                echo '<a href="' . $pathToProject . '/modules/' . $folder . '/' . $folderName . 'View.php">📁 ' . $folderName . '</a>';
            }
        }
    }
    ?>
</aside>