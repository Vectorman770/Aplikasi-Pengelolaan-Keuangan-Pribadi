<?php
// Memuat class otomatis dari folder src (tidak perlu require satu-satu)
spl_autoload_register(function (string $class) {
    $folders = ['', 'Interfaces/', 'Models/', 'Exceptions/'];
    foreach ($folders as $folder) {
        $file = __DIR__ . '/' . $folder . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
