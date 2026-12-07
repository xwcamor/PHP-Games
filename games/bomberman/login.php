<?php
declare(strict_types=1);

// Keep the old login URL working while using index.php as the single login screen.
header('Location: index.php');
exit;
