<?php

// Simple autoloader for the application
spl_autoload_register(function ($className) {
    // Convert namespace to file path
    $classPath = str_replace('\\', DIRECTORY_SEPARATOR, $className);
    
    // Define the directories to search
    $directories = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/core/',
        __DIR__ . '/../app/utils/',
    ];
    
    foreach ($directories as $directory) {
        $filePath = $directory . $classPath . '.php';
        if (file_exists($filePath)) {
            require_once $filePath;
            return;
        }
    }
    
    // If not found in app directories, try the class name directly
    foreach ($directories as $directory) {
        $filePath = $directory . $className . '.php';
        if (file_exists($filePath)) {
            require_once $filePath;
            return;
        }
    }
});

// Include utility functions
require_once __DIR__ . '/../app/utils/helpers.php';
require_once __DIR__ . '/../app/utils/toast.php';
