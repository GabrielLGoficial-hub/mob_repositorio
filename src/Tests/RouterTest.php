<?php
require_once __DIR__ . '/TestAbstract.php';
require_once __DIR__ . '/../Domain/Entity/Router.php';

use mob\Router\Router;
use mob\Test\TestAbstract;

final class RouterTest extends TestAbstract
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
    }

    public function callGetterAndSetter(): void {
        $router = $this->router;
        $this->message = "<b>Iniciando testes de getters e setters:</b><br>";
        
    }
}
