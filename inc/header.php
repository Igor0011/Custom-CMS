<header>
    <div class="hamburger" id="hamburger">&#9776;</div>
    <?php
    if ($currentDirName == 'DashBoard') {
    ?>
        <h2><?= $currentDirName ?> </h2>

    <?php } else {


        function isMobile()
        {
            return preg_match('/Mobile|Android|BlackBerry|iPhone|iPad|iPod|Opera Mini/i', $_SERVER['HTTP_USER_AGENT']);
        }



    ?>
        <h2><?php
            if ($currentDirName == 'Rezervacija') {

            ?>
                <a style="text-decoration: none;" href="<?= $pathToProject . '/modules/' . $currentDirName . '/' . $currentDirName . 'Kalendar.php' ?>">🗓️</a>
            <?php
            }
            if (isMobile()) {
            ?>
                <a style="text-decoration: none;" href="<?= $pathToProject . '/modules/' . $currentDirName . '/' . $currentDirName . 'View.php' ?>"><?= substr($currentDirName, 0, 3) ?></a>
            <?php
                // echo substr($currentDirName, 0, 3);
            } else {
            ?>
                <a style="text-decoration: none;" href="<?= $pathToProject . '/modules/' . $currentDirName . '/' . $currentDirName . 'View.php' ?>"><?= $currentDirName ?></a>
            <?php
                // echo $currentDirName;
            } ?> > <a style="text-decoration: none;" href="<?= $pathToProject . '/modules/' . $currentDirName . '/' . $currentDirName . 'Edit.php' ?>">New</a>
        </h2>
    <?php
    }
    ?>
    <div class="search-profile">
        <!-- <input type="text" placeholder="Search users..."> -->
        <div class="profile-dropdown-container">
            <div class="profile" id="profileBtn"><?= mb_strtoupper(mb_substr($_SESSION['username'], 0, 2)) ?> ▾</div>
            <div class="profile-dropdown" id="profileMenu">
                <a href="<?= $pathToProject ?>/login.php?logout=1">Logout</a>
            </div>
        </div>
    </div>
</header>