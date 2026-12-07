<?php

declare(strict_types=1);

abstract class Model
{
    protected static function db(): PDO
    {
        return db();
    }

    protected static function tableName(): string
    {
        return strtolower((new ReflectionClass(static::class))->getShortName()) . 's';
    }
}
