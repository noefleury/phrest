<?php

namespace NoeFleury\Phrest;

use NoeFleury\Phrest\Http\Router;

class Application
{

    public function run(): void
    {
        new Router()->handleRequest();
    }

}