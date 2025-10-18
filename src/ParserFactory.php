<?php

namespace Musclecrab\Gcodeparser;

use Musclecrab\Gcodeparser\CuraParser;
use Musclecrab\Gcodeparser\OrcaParser;

class ParserFactory {

    private static array $slicers = [
        'orca'  => [
            'class' => OrcaParser::class,
            'pattern' => '/OrcaSlicer/',
        ],
        'cura'  => [
            'class' => CuraParser::class,
            'pattern' => '/Cura_SteamEngine/',
        ]
    ];

    /**
     * Will return the correct GCODE parser based on the provided file.
     * @param string $filePath The GCODE file path
     * @throws \RuntimeException If the file fails to open
     * @return object|null The correct GCODE parser
     */
    public static function getParser(string $filePath): ?ParserInterface {
        $file_handle = fopen($filePath, 'r');
        if (!$file_handle) {
            throw new \RuntimeException("Failed to open file: $filePath");
        }
        $parser = null;
        try{
            while(!feof($file_handle)){
                $line = fgets($file_handle);
                foreach (self::$slicers as $info) {
                    if (preg_match($info['pattern'], $line)) {
                        $className = $info['class'];
                        if ($className !== null && class_exists($className)) {
                            $parser = new $className();
                            break 2;
                        }
                    }
                }
            }
        } finally {
            fclose($file_handle);
        }
        return $parser;
    }
}