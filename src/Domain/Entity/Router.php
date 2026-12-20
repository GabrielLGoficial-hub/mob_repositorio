<?php
namespace mob\Router;

final class Router
{
    private string $httpMethod;
    private string $uri;
    private array $postRoutes = [
        "/api",
        "/controller"
    ];
    private array $getRoutes = [
        "/registro",
        "/login",
        "/home",
        "/sheets",
        "/profile",
        "/safeAdmins"
    ];

    private array $securityRoutes = [
        "/safeAdmins",
        "/home",
        "/sheets",
        "/profile"
    ];

    public function __construct()
    {
        $this->httpMethod = $_SERVER['REQUEST_METHOD'] ?? "";
        $this->uri = $_SERVER['REQUEST_URI'] ?? "";
    }


    public function getHttpMethod(): string
    {
        return $this->httpMethod;
    }

    public function setHttpMethod(string $method): void
    {
        $this->httpMethod = $method;
    }

    public function getUri(): string
    {
        return $this->httpMethod;
    }

    public function setUri(string $uri): void
    {
        $this->uri = $uri;
    }

    public function getPostRoutes(): array
    {
        return $this->postRoutes;
    }

    public function setPostRoutes(string $route): void
    {
        $postRoutes = $this->getPostRoutes();
        array_push($postRoutes, $route);
    }

    public function getGetRoutes(): array
    {
        return $this->getRoutes;
    }

    public function setGetRoutes(string $route): void
    {
        $getRoutes = $this->getGetRoutes();
        array_push($getRoutes, $route);
    }

    public function getSecurityRoutes(): array
    {
        return $this->securityRoutes;
    }

    public function setSecurityRoutes(string $route): void
    {
        $securityRoutes = $this->securityRoutes;
        array_push($securityRoutes, $route);
    }

    public function returnPostRouteRequired(): string
    {
        $postRoutes = $this->getPostRoutes();
        $uri = $this->getUri();
        $httpMethod = $this->getHttpMethod();

        return isset($postRoutes[$uri]) && $httpMethod == "POST" ? $postRoutes[$uri] : "";
    }

    public function returnGetRouteRequired(): string
    {
        $getRoutes = $this->getGetRoutes();
        $uri = $this->getUri();
        $httpMethod = $this->getHttpMethod();

        return isset($getRoutes[$uri]) && $httpMethod === "GET" ? $getRoutes[$uri] : "";
    }

    public function isSecurityRoute(string $uri): bool
    {
        $securityRoutes = $this->getSecurityRoutes();
        return in_array($uri, $securityRoutes);
    }
}
