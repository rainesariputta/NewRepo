<?php

/** Tiny PSR-4 style loader for the Core\ namespace (no Composer needed). */
spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'Core\\')) {
        $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, 5)) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});
