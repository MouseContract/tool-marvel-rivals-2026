<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = '3y5p-2b5756';
    private const SCORES = ["core" => 7, "utils" => 4, "misc" => 6];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// dyj6-837a
