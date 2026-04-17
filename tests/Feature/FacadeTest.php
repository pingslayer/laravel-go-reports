<?php

namespace Tests\Feature;

use Tests\TestCase;
use LaravelGoReports\JSONReport;
use LaravelGoReports\ReportClient;

class FacadeTest extends TestCase
{
    /** @test */
    public function the_facade_resolves_to_the_report_client()
    {
        $instance = JSONReport::getFacadeRoot();

        $this->assertInstanceOf(ReportClient::class, $instance);
    }
}
