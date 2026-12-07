<?php?>
<nav>
    <a href="index.php">Home</a>
    <?php if (is_logged_in()):?>
        <span>Hi,<?= e($_SESSION['fullname'])?></span>
        <a href="logout.php">Log out</a>
    <?php else:?>
        <a href="register.php">Register</a>
        <a href="index.php">Log in</a>
    <?php endif;?>
</nav>
<hr>
