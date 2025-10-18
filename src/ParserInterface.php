<?php

namespace Musclecrab\Gcodeparser;

Interface ParserInterface{

    /**
     * @param string $filePath
     * @return array{print_time: string|null, filament_used: string|null}
     */
    function getEstimates(string $filePath): array;
}