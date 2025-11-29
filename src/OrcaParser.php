<?php
namespace Musclecrab\Gcodeparser;

use Musclecrab\Gcodeparser\ParserInterface;

class OrcaParser implements ParserInterface {

    const TIME_PATTERN = "/^; estimated printing time.*=\s*(.*)$/i";
    const FILAMENT_PATTERN = "/; filament used \[mm\] =\s*([\d\.]+)/i";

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
                    $result['print_time'] = $this->timeToMinutes($matches[1]);
                }elseif(preg_match(self::FILAMENT_PATTERN, $line, $matches)){
                    $result['filament_used'] = $this->mmToM((float) $matches[1]);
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

    /**
     * Converts millimeters to meters.
     * @param float $value the millimiter value to convert.
     * @return float|int the converted value.
     */
    private function mmToM(float $value): float {
        return $value / 1000;
    }

    /**
     * Converts a string time format to a number of seconds.
     * 
     * Intended format: "1d 5h 30m 5s". All of these are optional and
     * they don't need to be in order.
     * @param string $time The time string to convert
     * @return float|int The original value converted to seconds.
     */
    private function timeToSeconds(string $time): float {
        if (preg_match("/(\d+)d/", $time, $days)) {
            $days = ((float) $days[1]) * 86400;
        } else {
            $days = 0;
        }
        if (preg_match("/(\d+)h/", $time, $hours)) {
            $hours = ((float) $hours[1]) * 3600;
        } else {
            $hours = 0;
        }
        if (preg_match("/(\d+)m/", $time, $minutes)) {
            $minutes = ((float) $minutes[1]) * 60;
        } else {
            $minutes = 0;
        }
        if (preg_match("/(\d+)s/", $time, $seconds)) {
            $seconds = (float) $seconds[1];
        } else {
            $seconds = 0;
        }

        return $days + $hours + $minutes + $seconds;
    }

    private function timeToMinutes($seconds): float {
        return $this->timeToSeconds($seconds) / 60;
    }
}