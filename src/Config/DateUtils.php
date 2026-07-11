<?php
namespace APP\Config;
class DateUtils{
    private function __construct()
    {
    }

    public static function stringToDate(string $dateString):\DateTime{
        return new \DateTime($dateString);
    }
    
}