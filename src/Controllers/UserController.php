<?php

namespace TodosAPI\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Views\Twig;

class UserController
{
    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'auth.twig', [
            'title' => 'Connexion/Inscription'
        ]);
    }
}
