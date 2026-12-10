<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = '3y5p-2b5756';
    private const SCORES = ["core" => 5, "utils" => 3, "misc" => 6];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// v8t9-0576
