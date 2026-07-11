<?php
namespace APP\Config;

use APP\Controller\AdherentController;
use APP\Controller\EmpruntController;
use APP\Controller\LivreController;
use APP\Controller\SecurityController;

class Router{
    public function __construct()
    {
        
    }

    private array $routes =[
        "/Livre/form"=>[
            "controller"=>LivreController::class,
            "action"=>"form"
        ],
        "/Livre/create"=>[
            "controller" => LivreController::class,
            "action" => "create"
        ],
        "/Livre/liste"=>[
            "controller" => LivreController::class,
            "action" => "liste"
        ],
        "/" => [
            "controller" => SecurityController::class,
            "action" => "login"
        ],
        "/security/inscription" => [
            "controller" => SecurityController::class,
            "action" => "inscription"
        ],
        "/security/login" => [
            "controller" => SecurityController::class,
            "action" => "login"
        ],
        "/security/logout" => [
            "controller" => SecurityController::class,
            "action" => "logout"
        ],
        "/security/create" => [
            "controller" => SecurityController::class,
            "action" => "create"
        ],
        "/Adherent/liste" => [
            "controller" => AdherentController::class,
            "action" => "liste"
        ],
        "/Emprunt/liste" => [
            "controller" => EmpruntController::class,
            "action" => "liste"
        ],
        "/Emprunt/create" => [
            "controller" => EmpruntController::class,
            "action" => "create"
        ],
        "/Emprunt/form" => [
            "controller" => EmpruntController::class,
            "action" => "form"
        ]

    ];

  public function resolve(string $uri):void{
        if(!array_key_exists($uri, $this->routes)){
            http_response_code(404);
            echo "Page not found \n";
            return;
        }

        $route = $this->routes[$uri];
        $controllerClass = $route['controller'];
        $action = $route['action'];
        
        $controller = new $controllerClass();
        $controller->$action();
   }
}