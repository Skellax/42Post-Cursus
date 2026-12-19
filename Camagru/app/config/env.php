<?php


function loadEnv(string $filePath)
{
    if (!file_exists($filePath)) {
        throw new Exception("Env file not found: " . $filePath);
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        list($name, $value) = explode('=', $line, 2);
        $_ENV[$name] = $value;
        putenv(sprintf('%s=%s', $name, $value));
    }
}