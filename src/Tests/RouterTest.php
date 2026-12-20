<?php

use mob\Router\Router;
use mob\Test\TestAbstract;

final class RouterTest extends TestAbstract
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
    }

    public function callGetterAndSetter(): void
    {
        $router = $this->router;
        $this->message = "<b>Iniciando testes de getters e setters:</b><br>";
        $this->message .= "<p>Obtendo metodo http:" .
            $router->getHttpMethod() . "<br>Setando metodo http: ";

        $router->setHttpMethod("POST");
        $this->message .= $router->getHttpMethod() . "<br>";
        $this->message .= "Obtendo uri: " . $router->getUri() . "<br>";
        $this->message .= "Setendo uri: ";
        $router->setUri("/teste");
        $this->message .= $router->getUri() . "<br>";
        $this->message .= "Obtendo rotas post: " . print_r($router->getPostRoutes(), true) . "<br>";
        $this->message .= "Setando rota post: ";
        $router->setPostRoutes("/testePost");
        $this->message .= print_r($router->getPostRoutes(), true) . "<br></p>";
    }

    public function testReturnPostRouteRequired(): void
    {
        $router = $this->router;

        try {
            $this->message .= "<br><b>Iniciando do metodo returnPostRouteRequired:</b><br>";
            $this->message .= "Setando url de teste...<br>";

            $router->setUri("/api");
            $requiredPostRoute = $router->returnPostRouteRequired();

            if ($requiredPostRoute === "") {
                $this->assertFalse("<br>Não foi possivel localizar a rota setada<br>");
            }

            $this->message .= "A rota" . $requiredPostRoute . "foi localizada com sucesso<br>";
        } catch (Exception $e) {
            $this->message .= $e->getMessage();
        }
    }

    public function testReturnGetRouteRequired(): void
    {
        $router = $this->router;

        $this->message .= "<br><b>Iniciando o teste do metodo returnGetRouteRequired<b><br>";
        $this->message .= "Setando url de teste...<br>";
        $postRouteRequired = $router->returnPostRouteRequired();

        if ($postRouteRequired === "") {
            $this->assertFalse("O a rota não pode ser entrada...");
        }

        $this->assertValid("A rota: " . $postRouteRequired  . " foi encontrada com sucesso...");
    }
}
