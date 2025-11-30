<?php
class LoggerManager {
    private static $instance = null;
    private static $logsDir = __DIR__ . '/../logs';
    private static $maxLogSize = 10485760;
    
    private static $logFiles = [
        'app'   => 'app.log',
        'error' => 'error.log',
        'debug' => 'debug.log'
    ];
    
    private static $initialized = false;
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
            self::init();
        }
        return self::$instance;
    }
    
    public static function init() {
        if (self::$initialized) {
            return;
        }
        
        if (!is_dir(self::$logsDir)) {
            @mkdir(self::$logsDir, 0755, true);
        }
        
        @chmod(self::$logsDir, 0755);
        
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
        
        self::$initialized = true;
    }
    
    public static function handleError($errno, $errstr, $errfile, $errline, $errcontext = []) {
        $errorType = self::getErrorType($errno);
        
        $logData = [
            'type'    => $errorType,
            'file'    => basename($errfile),
            'line'    => $errline,
            'message' => $errstr,
            'trace'   => self::getStackTrace(),
        ];
        
        if ($errno === E_ERROR || $errno === E_PARSE || $errno === E_CORE_ERROR) {
            self::error($errstr, $logData);
        } elseif ($errno === E_WARNING || $errno === E_CORE_WARNING) {
            self::warning($errstr, $logData);
        } elseif ($errno === E_NOTICE || $errno === E_STRICT || $errno === E_DEPRECATED) {
            self::debug($errstr, $logData);
        } else {
            self::info($errstr, $logData);
        }
        
        return false;
    }
    
    public static function handleException($exception) {
        $logData = [
            'type'      => get_class($exception),
            'file'      => basename($exception->getFile()),
            'line'      => $exception->getLine(),
            'message'   => $exception->getMessage(),
            'code'      => $exception->getCode(),
            'trace'     => $exception->getTraceAsString(),
        ];
        
        self::error($exception->getMessage(), $logData);
    }
    
    public static function handleShutdown() {
        $lastError = error_get_last();
        if ($lastError !== null && in_array($lastError['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            $logData = [
                'type'    => self::getErrorType($lastError['type']),
                'file'    => basename($lastError['file']),
                'line'    => $lastError['line'],
                'message' => $lastError['message'],
                'trace'   => self::getStackTrace(),
                'fatal'   => true,
            ];
            
            self::error('Fatal Error: ' . $lastError['message'], $logData);
        }
    }
    
    private static function getErrorType($errno) {
        $errorTypes = [
            E_ERROR             => 'E_ERROR',
            E_WARNING           => 'E_WARNING',
            E_PARSE             => 'E_PARSE',
            E_NOTICE            => 'E_NOTICE',
            E_CORE_ERROR        => 'E_CORE_ERROR',
            E_CORE_WARNING      => 'E_CORE_WARNING',
            E_COMPILE_ERROR     => 'E_COMPILE_ERROR',
            E_COMPILE_WARNING   => 'E_COMPILE_WARNING',
            E_USER_ERROR        => 'E_USER_ERROR',
            E_USER_WARNING      => 'E_USER_WARNING',
            E_USER_NOTICE       => 'E_USER_NOTICE',
            E_STRICT            => 'E_STRICT',
            E_RECOVERABLE_ERROR => 'E_RECOVERABLE_ERROR',
            E_DEPRECATED        => 'E_DEPRECATED',
            E_USER_DEPRECATED   => 'E_USER_DEPRECATED',
        ];
        
        return $errorTypes[$errno] ?? 'UNKNOWN_ERROR';
    }
    
    public static function info($message, $context = []) {
        self::write('INFO', $message, $context, 'app');
    }
    
    public static function error($message, $context = []) {
        self::write('ERROR', $message, $context, 'error');
        self::write('ERROR', $message, $context, 'app');
    }
    
    public static function warning($message, $context = []) {
        self::write('WARNING', $message, $context, 'app');
    }
    
    public static function debug($message, $context = []) {
        self::write('DEBUG', $message, $context, 'debug');
    }
    
    public static function critical($message, $context = []) {
        self::write('CRITICAL', $message, $context, 'error');
        self::write('CRITICAL', $message, $context, 'app');
    }
    
    private static function write($level, $message, $context = [], $logType = 'app') {
        try {
            $logFile = self::$logsDir . '/' . self::$logFiles[$logType];
            
            self::rotateIfNeeded($logFile);
            
            $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
            $caller = isset($trace[1]) ? $trace[1] : [];
            $file = basename($caller['file'] ?? 'unknown');
            $line = $caller['line'] ?? 0;
            
            $timestamp = date('Y-m-d H:i:s');
            $pid = getmypid();
            $user = $_SERVER['REMOTE_USER'] ?? $_SESSION['user_id'] ?? 'anonymous';
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            
            $contextStr = '';
            if (!empty($context)) {
                $contextStr = ' | ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
            
            $logEntry = "[$timestamp] [PID:$pid] [IP:$ip] [USER:$user] [$level] [$file:$line] $message$contextStr" . PHP_EOL;
            
            @file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
            
        } catch (Exception $e) {
            @error_log("LoggerManager failed: " . $e->getMessage());
        }
    }
    
    private static function rotateIfNeeded($logFile) {
        if (!file_exists($logFile)) {
            return;
        }
        
        $fileSize = filesize($logFile);
        
        if ($fileSize >= self::$maxLogSize) {
            $timestamp = date('YmdHi');
            $rotatedFile = $logFile . '.' . $timestamp;
            
            if (@rename($logFile, $rotatedFile)) {
                self::compressOldLogs(dirname($logFile));
            }
        }
    }
    
    private static function compressOldLogs($logsDir) {
        $files = @glob($logsDir . '/*.log.*');
        
        if ($files === false) {
            return;
        }
        
        $retentionTime = time() - (30 * 24 * 60 * 60);
        
        foreach ($files as $file) {
            if (filemtime($file) < $retentionTime) {
                @unlink($file);
            }
        }
    }
    
    private static function getStackTrace() {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);
        $stackTrace = [];
        
        foreach ($trace as $frame) {
            $stackTrace[] = [
                'file'     => basename($frame['file'] ?? 'unknown'),
                'line'     => $frame['line'] ?? 0,
                'function' => $frame['function'] ?? 'unknown',
                'class'    => $frame['class'] ?? null,
                'type'     => $frame['type'] ?? null,
            ];
        }
        
        return $stackTrace;
    }
}

LoggerManager::init();

if (!function_exists('log_info')) {
    function log_info($message, $context = []) {
        LoggerManager::info($message, $context);
    }
}

if (!function_exists('log_error')) {
    function log_error($message, $context = []) {
        LoggerManager::error($message, $context);
    }
}

if (!function_exists('log_debug')) {
    function log_debug($message, $context = []) {
        LoggerManager::debug($message, $context);
    }
}

if (!function_exists('log_warning')) {
    function log_warning($message, $context = []) {
        LoggerManager::warning($message, $context);
    }
}

if (!function_exists('log_critical')) {
    function log_critical($message, $context = []) {
        LoggerManager::critical($message, $context);
    }
}
?>
