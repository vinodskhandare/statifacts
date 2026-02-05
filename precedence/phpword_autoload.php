<?php
// phpword_autoload.php
spl_autoload_register(function ($class) {
    // The prefix for PhpWord classes
    $prefix = 'PhpOffice\\PhpWord\\';

    // Directory where PhpWord files are located
$base_dir = '../../vendor/PhpOffice/PhpWord/';

    // Check if the class uses the PhpWord namespace
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Construct the file path
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // If the file exists, include it
    if (file_exists($file)) {
        require $file;
    }
});
