<?php
namespace APP\Config;
abstract class AbstractController{
    protected function render(string $view, array $data = []):void{
        extract($data);
        require_once dirname(__DIR__)."/View/layout/header.php";
        require_once dirname(__DIR__)."/View/$view.php";
        require_once dirname(__DIR__)."/View/layout/footer.php";
    }

    protected function __construct()
    {
        
    }

    abstract public function create():void;
    abstract public function liste():void;
    abstract public function form():void;
}