<?php

echo '<h3>Pemeriksaan PHP Apache</h3>';

echo 'PHP Version: ' . PHP_VERSION . '<br>';
echo 'Loaded php.ini: ' . php_ini_loaded_file() . '<br>';
echo 'Extension ZIP: ' . (extension_loaded('zip') ? 'AKTIF' : 'TIDAK AKTIF') . '<br>';
echo 'ZipArchive: ' . (class_exists('ZipArchive') ? 'TERSEDIA' : 'TIDAK TERSEDIA') . '<br>';