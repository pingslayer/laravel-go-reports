<?php

namespace Tests\Unit;

use Tests\TestCase;
use LaravelGoReports\ReportClient;
use Illuminate\Support\Facades\DB;

class ReportClientTest extends TestCase
{
    /** @test */
    public function it_extracts_sql_and_bindings_from_query_builder()
    {
        // Build a query using Laravel's DB builder
        $query = DB::table('reports')
            ->where('status', 'completed')
            ->where('amount', '>', 500);

        $sql = $query->toSql();
        $bindings = $query->getBindings();

        // Use a more flexible assertion that ignores the specific quote marks (matches ` or " )
        $this->assertStringMatchesFormat('select * from %creports%c where %cstatus%c = ? and %camount%c > ?', $sql);
        $this->assertEquals(['completed', 500], $bindings);
    }

    /** @test */
    public function it_handles_complex_joins_in_extraction()
    {
        $query = DB::table('reports')
            ->join('users', 'users.id', '=', 'reports.user_id')
            ->select('reports.*', 'users.name')
            ->where('users.role', 'admin');

        $sql = $query->toSql();
        
        // Assert substrings appear, ignoring specific quote styles
        $this->assertStringContainsString('join', strtolower($sql));
        $this->assertStringMatchesFormat('%a%cusers%c on %cusers%c.%cid%c = %creports%c.%cuser_id%c%a', $sql);
    }
}
