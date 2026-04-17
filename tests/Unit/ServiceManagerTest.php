<?php

namespace Tests\Unit;

use Tests\TestCase;
use LaravelGoReports\ServiceManager;

class ServiceManagerTest extends TestCase
{
    /** @test */
    public function it_can_detect_binary_path_correctly()
    {
        $manager = new ServiceManager();
        $path = $manager->getBinaryPath();

        // On Linux, it should point to report-service-linux
        if (PHP_OS_FAMILY === 'Linux') {
            $this->assertStringContainsString('report-service-linux', $path);
        }

        // The path should be absolute
        if (PHP_OS_FAMILY !== 'Windows') {
            $this->assertStringStartsWith('/', $path);
        }
        
        // It should be within the bundle directory
        $this->assertStringContainsString('bin', $path);
    }
}
