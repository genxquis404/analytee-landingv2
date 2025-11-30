<?php
class Logger {
    private static $logFile;
    private static $logsDir = __DIR__ . '/../logs';
    
    public static function init() {
        if (!is_dir(self::$logsDir)) {
            mkdir(self::$logsDir, 0755, true);
        }
        self::$logFile = self::$logsDir . '/app.log';
    }
    
    private static function write($level, $message, $context = []) {
        if (!self::$logFile) {
            self::init();
        }
        
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
        $caller = isset($trace[1]) ? $trace[1] : [];
        $file = basename($caller['file'] ?? 'unknown');
        $line = $caller['line'] ?? 0;
        
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' | ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';
        $logEntry = "[$timestamp] [$level] [$file:$line] $message$contextStr" . PHP_EOL;
        
        error_log($logEntry, 3, self::$logFile);
    }
    
    public static function info($message, $context = []) {
        self::write('INFO', $message, $context);
    }
    
    public static function error($message, $context = []) {
        self::write('ERROR', $message, $context);
    }
    
    public static function debug($message, $context = []) {
        self::write('DEBUG', $message, $context);
    }
    
    public static function warning($message, $context = []) {
        self::write('WARNING', $message, $context);
    }
}

Logger::init();
?>
