<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Writes the whole database as SQL, in PHP alone because shared hosting often blocks mysqldump.
 * يكتب قاعدة البيانات كاملة بالكود وحده، لأن الاستضافات المشتركة تمنع غالبًا أدوات النسخ
 */
final class DatabaseExport
{
    /**
     * Short-lived data: the tables are kept but their rows are not worth restoring, and sessions are sensitive.
     * بيانات مؤقتة: تُنسخ جداولها فارغة، لأن الجلسات حساسة والباقي لا يستحق الاسترجاع
     */
    private const STRUCTURE_ONLY = [
        'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens',
    ];

    private const ROWS_PER_INSERT = 100;

    /**
     * Gives the file to $write piece by piece.
     * يعطي الملف قطعة بعد قطعة
     *
     * @param  callable(string): void  $write
     */
    public static function stream(callable $write): void
    {
        $sqlite = DB::getDriverName() === 'sqlite';

        $write('-- '.config('app.name').', '.now()->toDateTimeString()."\n\n");
        // Tables come in any order, so the links between them are not checked until the end.
        // الجداول تأتي بأي ترتيب، لذلك يتوقف فحص الروابط بينها حتى النهاية
        $write($sqlite
            ? "PRAGMA foreign_keys = OFF;\n\n"
            : "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\nSET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n\n");

        // One transaction, so every table is read as it was at the same moment.
        // عملية واحدة، فتُقرأ كل الجداول كما كانت في اللحظة نفسها
        DB::transaction(function () use ($write, $sqlite) {
            foreach (Schema::getTableListing(Schema::getCurrentSchemaName(), schemaQualified: false) as $table) {
                self::table($table, $write, $sqlite);
            }
        });

        $write($sqlite ? "PRAGMA foreign_keys = ON;\n" : "SET FOREIGN_KEY_CHECKS = 1;\n");
    }

    /**
     * One table: the command that creates it, then its rows.
     * جدول واحد: أمر إنشائه ثم صفوفه
     */
    private static function table(string $table, callable $write, bool $sqlite): void
    {
        $name = DB::getQueryGrammar()->wrapTable($table);

        $create = $sqlite
            ? DB::table('sqlite_master')->where('tbl_name', $table)->whereNotNull('sql')->orderByDesc('type')->pluck('sql')->implode(";\n")
            : ((array) DB::selectOne("SHOW CREATE TABLE {$name}"))['Create Table'];

        $write("DROP TABLE IF EXISTS {$name};\n{$create};\n\n");

        if (in_array($table, self::STRUCTURE_ONLY, true)) {
            return;
        }

        foreach (DB::table($table)->cursor()->chunk(self::ROWS_PER_INSERT) as $rows) {
            $columns = DB::getQueryGrammar()->columnize(array_keys((array) $rows->first()));
            $values = $rows->map(fn (object $row) => '('.implode(', ', array_map(self::literal(...), (array) $row)).')');

            $write("INSERT INTO {$name} ({$columns}) VALUES\n{$values->implode(",\n")};\n\n");
        }
    }

    /**
     * A value as SQL writes it, with its quotes made safe.
     * القيمة كما تُكتب في الأوامر، مع حماية علامات الاقتباس
     */
    private static function literal(mixed $value): string
    {
        return match (true) {
            $value === null => 'NULL',
            is_int($value), is_float($value) => (string) $value,
            default => DB::getPdo()->quote($value),
        };
    }
}
