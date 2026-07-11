<?php
namespace APP\Config;
class Validator{
    private function __construct()
    {
        
    }

    public static array $errors = [];

    public static function isEmpty(string $data, string $key, string $sms = "Champs obligatoire"):void{
        if(empty($data)) {
            self::$errors[$key] = $sms;
        }
    }

    public static function getErrors():?array{
        return self::$errors;
    }

    public static function validate():bool
    {
        return count(self::$errors) == 0;
    }
}