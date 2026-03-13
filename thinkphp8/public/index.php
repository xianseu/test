<?php

declare(strict_types=1);

use think\App;
use think\exception\HttpException;

require __DIR__ . '/../vendor/autoload.php';

try {
    $app = new App();
    $http = $app->http;
    $response = $http->run();
    $response->send();
    $http->end($response);
} catch (HttpException $e) {
    throw $e;
}
