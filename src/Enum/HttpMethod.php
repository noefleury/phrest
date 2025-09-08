<?php

namespace NoeFleury\Phrest\Enum;

enum HttpMethod: string
{

    case Get = 'GET';
    case Post = 'POST';
    case Put = 'PUT';
    case Patch = 'PATCH';
    case Delete = 'DELETE';

}