<?php

namespace NoeFleury\Phrest\Http;

use NoeFleury\Phrest\Enum\HttpMethod;

class Router
{

    private HttpMethod $method;
    private string $uri;
    private array $data;

    public function __construct()
    {
        $this->method = HttpMethod::from($_SERVER['REQUEST_METHOD']);
        $this->uri    = rtrim($_SERVER['PATH_INFO'], '/') ?? '';
        $this->data   = $this->buildDataFromMethod();
    }

    public function __toString(): string
    {
        return $this->method->value.' '.$this->uri.' '.json_encode($this->data);
    }

    private function buildDataFromMethod()
    {
        return $this->method === HttpMethod::Get ? $_GET : $this->buildDataFromPayload();
    }

    private function buildDataFromPayload()
    {
        if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
            return json_decode(file_get_contents('php://input'), true);
        }

        return $_POST;
    }

    public function handleRequest(): void
    {
        echo "Request handled : $this";
    }

}