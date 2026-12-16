<?php


namespace TheCodingMachine\FluidSchema;


use function array_keys;
use function count;
use function implode;
use function is_array;
use function is_bool;
use function is_float;
use function is_int;
use function is_string;
use function preg_match;
use function range;
use function var_export;

class DoctrineAttributeDumper
{
    /**
     * Write a string representing the arguments of a PHP attribute.
     *
     * - a scalar is passed as a single positional argument
     * - an array is passed as an argument list: integer keys produce positional arguments,
     *   string keys produce named arguments
     *
     * @param mixed $item
     */
    public static function exportValues($item): string
    {
        if ($item === null) {
            return '';
        }
        if ($item === []) {
            return '([])';
        }
        if (!is_array($item)) {
            return '('.self::exportValue($item).')';
        }

        $arguments = [];
        $hasNamedArgument = false;
        foreach ($item as $key => $value) {
            if (is_int($key)) {
                if ($hasNamedArgument) {
                    throw new \RuntimeException('Cannot use a positional argument after a named argument in a PHP attribute.');
                }
                $arguments[] = self::exportValue($value);
            } else {
                if (!preg_match('/^[a-zA-Z_\x80-\xff][a-zA-Z0-9_\x80-\xff]*$/', $key)) {
                    throw new \RuntimeException('Invalid named argument "'.$key.'" in PHP attribute.');
                }
                $hasNamedArgument = true;
                $arguments[] = $key.': '.self::exportValue($value);
            }
        }
        return '('.implode(', ', $arguments).')';
    }

    /**
     * @param mixed $item
     */
    private static function exportValue($item): string
    {
        if ($item === null) {
            return 'null';
        }
        if (is_bool($item)) {
            return $item ? 'true' : 'false';
        }
        if (is_string($item) || is_int($item) || is_float($item)) {
            return var_export($item, true);
        }
        if (is_array($item)) {
            $values = [];
            if (self::isAssoc($item)) {
                foreach ($item as $key => $value) {
                    $values[] = var_export($key, true).' => '.self::exportValue($value);
                }
            } else {
                foreach ($item as $value) {
                    $values[] = self::exportValue($value);
                }
            }
            return '['.implode(', ', $values).']';
        }
        throw new \RuntimeException('Cannot serialize value in PHP attribute.');
    }

    private static function isAssoc(array $arr): bool
    {
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}
