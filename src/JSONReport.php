<?php

namespace LaravelGoReports;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Illuminate\Http\Response generate(array $config)
 * @method static \Illuminate\Http\Response fromEloquent(\Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder $query)
 * 
 * @see \LaravelGoReports\ReportClient
 */
class JSONReport extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'report.engine';
    }
}
