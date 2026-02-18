<?php

namespace Core;

use Core\Enums\LogType;

class Logger
{
    public static function log($content, LogType $type): void
    {
        $path = base_path('logs/' . $type->value . '.log');
        if (@file_put_contents($path, $content, FILE_APPEND) === false) {
            exit("Error writing log file");
        }
    }

    public static function getLogs(LogType $type): string
    {
        $file = base_path('logs/'. $type->value . '.log');
        $content = @file_get_contents($file);
        if (empty($content)) {
            return "No content in log file";
        }
        return $content;
    }

    public static function clearLogs(LogType $type): void
    {
        $file = base_path('logs/'. $type->value . '.log');
        @file_put_contents($file, '');
    }
}
