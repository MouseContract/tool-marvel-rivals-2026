<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = '3y5p-2b5756';
    private const SCORES = ["core" => 3, "utils" => 5, "misc" => 9];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// bugc-de52
