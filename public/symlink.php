<?php
// Skrip ini dibuat untuk mempermudah pembuatan symlink storage di Shared Hosting (cPanel)
// yang tidak memiliki akses SSH / Terminal.
// Cukup akses URL: namadesa.id/symlink.php

$target = __DIR__.'/../storage/app/public';
$shortcut = __DIR__.'/storage';

if(file_exists($shortcut)) {
    echo "Symlink already exists!";
} else {
    symlink($target, $shortcut);
    echo "Symlink created successfully!";
}
?>
