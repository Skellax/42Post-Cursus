
<?php

// Utility for logging messages and errors

require_once __DIR__ . '/../enums/logger.php';

class Logger {


    public static function log(LoggerStatus $status, string $message, int $code = 0): void {
        if ($_ENV['APP_DEBUG'] !== true) {
            return;
        }
        $dirLog = __DIR__ . '/../logs/';
        if (!is_dir($dirLog)) {
            mkdir($dirLog, 777, true);
        }
        $logFile = $dirLog . sprintf('camagru_%s.log', strtolower(Logger::type($status)));
        $timestamp = date('Y-m-d H:i:s', (new DateTime('now', new DateTimeZone('Europe/Paris')))->getTimestamp());
        $level = getLabel($status);
        $host = "Camagru";
        $logMessage = sprintf("[@Timestamp: %s] [level: %s] [host: %s] %s (Code: %d)\n", $timestamp, $level, $host, $message, $code);
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }


    public static function  type(LoggerStatus $status): string {
        return getLabel($status);
    }
}