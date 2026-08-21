<?php
/**
 * Simple Native PSR-4 Autoloader
 * Smart Field Training Management System
 */

spl_autoload_register(function ($class) {
    // Prefix for our application namespace
    $prefix = 'App\\';
    
    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/app/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace namespace separators with directory separators in the relative class name, append .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load helper functions if available
if (file_exists(__DIR__ . '/app/Helpers/functions.php')) {
    require_once __DIR__ . '/app/Helpers/functions.php';
}