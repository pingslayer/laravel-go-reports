<?php

namespace LaravelGoReports;

class ServiceManager
{
    protected string $binaryPath;
    protected int $port;
    protected string $secretKey;

    public function __construct()
    {
        $this->port = config('report.port', 8081);
        $this->secretKey = config('report.secret_key', 'laravel-go-sync');
        $this->binaryPath = $this->resolveBinaryPath();
    }

    public function getBinaryPath(): string
    {
        return $this->binaryPath;
    }


    protected function resolveBinaryPath(): string
    {
        $os = PHP_OS_FAMILY;
        $base = realpath(__DIR__ . '/../bin');
        
        if ($os === 'Windows') {
            return $base . '/report-service-windows.exe';
        } elseif ($os === 'Darwin') {
            return $base . '/report-service-macos';
        } else {
            return $base . '/report-service-linux'; // Linux fallback
        }
    }

    public function isRunning(): bool
    {
        // Simple port check
        $connection = @fsockopen('127.0.0.1', $this->port, $errno, $errstr, 1);
        if (is_resource($connection)) {
            fclose($connection);
            return true;
        }
        return false;
    }

    public function start(): void
    {
        if ($this->isRunning()) {
            return;
        }

        if (!file_exists($this->binaryPath)) {
            throw new \RuntimeException("Embedded Go binary not found at: {$this->binaryPath}. Did you forget to compile it?");
        }

        // Ensure executable
        if (!is_executable($this->binaryPath)) {
            @chmod($this->binaryPath, 0755);
        }

        $env = "REPORT_ENGINE_SECRET=" . escapeshellarg($this->secretKey);
        
        $os = PHP_OS_FAMILY;
        if ($os === 'Windows') {
            // Background process for Windows
            pclose(popen("start /B cmd /C \"set {$env} && {$this->binaryPath}\" > NUL 2> NUL", "r"));
        } else {
            // Background process for Unix
            $cmd = "{$env} " . escapeshellarg($this->binaryPath) . " > /dev/null 2>&1 &";
            exec($cmd);
        }
    }
}
