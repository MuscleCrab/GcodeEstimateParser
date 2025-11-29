<?php
namespace Musclecrab\Gcodeparser;

use Musclecrab\Gcodeparser\ParserInterface;

class CuraParser implements ParserInterface {

    const TIME_PATTERN = "/;TIME:\s*([\d\.]+)/";
    const FILAMENT_PATTERN = "/;Filament used:\s*([\d\.]+)m/";

    /**
     * {@inheritdoc}
     */
    public function getEstimates(string $filePath): array {
        $file_handle = fopen($filePath, 'r');

        if (!$file_handle) {
            throw new \RuntimeException("Failed to open file: $filePath");
        }
        $result= [
            'print_time' => null,
            'filament_used' => null,
        ];

        try{
            while (!feof($file_handle)) {
                $line = fgets($file_handle);
                if (preg_match(self::TIME_PATTERN, $line, $matches)){
                    $result['print_time'] = $matches[1] / 60;
                }elseif(preg_match(self::FILAMENT_PATTERN, $line, $matches)){
                    $result['filament_used'] = (float) $matches[1];
                }
                if ($result['print_time'] !== null && $result['filament_used'] !== null) {
                    break;
                }
            }
        } finally {
            fclose($file_handle);
        }

        return $result;
    }
}