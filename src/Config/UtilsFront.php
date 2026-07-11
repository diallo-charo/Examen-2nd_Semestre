<?php
namespace APP\Config;
class UtilsFront{
    private function __construct()
    {
    }

    public static function returnOld(array $data, string $key):void{
        if(isset($data[$key])){
            echo $data[$key];
        }
    }

    public static function checkAndColorBorder(array $data, string $key,string $style = "border border-red-300 focus:ring-red-500 focus:border-red-500"){
        if(isset($data[$key])){
            echo $style;
        }
    }

    public static function showErrors(array $data, string $key){
        if (isset($data[$key])) {
            echo '<small class="text-red-500 text-sm mt-1">';
            echo htmlspecialchars($data[$key]);
            echo '</small>';
        }
    }




}