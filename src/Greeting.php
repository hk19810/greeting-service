<?php

namespace App;

use Firebase\JWT\JWT;
use GuzzleHttp\Client;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

final class Greeting
{
    public function render(string $name): string
    {
        $twig = new Environment(new ArrayLoader(['hello' => 'Hello {{ name }}!']));
        return $twig->render('hello', ['name' => $name]);
    }

    public function token(string $name, string $key): string
    {
        return JWT::encode(['sub' => $name], $key, 'HS256');
    }

    public function status(string $url): int
    {
        return (new Client(['timeout' => 5]))->get($url)->getStatusCode();
    }
}
