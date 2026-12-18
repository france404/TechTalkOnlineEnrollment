<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class SqlDate
{
    /**
     * Year extraction that works on both MySQL and PostgreSQL.
     */
    public static function year(string $column): string
    {
        return self::isPostgres()
            ? 'EXTRACT(YEAR FROM '.$column.')'
            : 'YEAR('.$column.')';
    }

    /**
     * Month extraction that works on both MySQL and PostgreSQL.
     */
    public static function month(string $column): string
    {
        return self::isPostgres()
            ? 'EXTRACT(MONTH FROM '.$column.')'
            : 'MONTH('.$column.')';
    }

    private static function isPostgres(): bool
    {
        return DB::connection()->getDriverName() === 'pgsql';
    }
}
