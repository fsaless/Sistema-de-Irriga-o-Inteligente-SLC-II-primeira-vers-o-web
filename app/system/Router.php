<?php

namespace pa\System;
use pa\Controllers\Main;
use Exception;

class Router
{
    public static function dispatch()
    {
        // Valores padrão
        $httpverb = $_SERVER['REQUEST_METHOD'];
        $controller = 'main';
        $method = 'index';

        // Verifica parâmetros de URI
        if (isset($_GET['ct'])) {
            $controller = $_GET['ct'];
        }

        if (isset($_GET['mt'])) {
            $method = $_GET['mt'];
        }

        // Obtém parâmetros
        $parameters = $_GET;

        // Remove parâmetros do controller e método
        if (key_exists('ct', $parameters)) {
            unset($parameters['ct']);
        }

        if (key_exists('mt', $parameters)) {
            unset($parameters['mt']);
        }

        // Tenta instanciar o controlador e executar o método
        try {
            $class = "pa\Controllers\\$controller";
            $controller = new $class();
            $controller->$method(...$parameters);          
        } catch (Exception $err) {
            die($err->getMessage());
        }
    }
}
