<?php

namespace TodosAPI\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Views\Twig;
use TodosAPI\Services\IAuthService;

class UserController
{
    private IAuthService $authService;

    public function __construct(IAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'auth.twig', [
            'title' => 'Connexion/Inscription'
        ]);
    }

    public function login(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = $request->getParsedBody();

        try {
            $user = $this->authService->login($data['email'], $data['password']);

            if (!$user) {
                return $response->withHeader('Location', '/auth?error=invalid_credentials')
                    ->withStatus(302);
            }

            session_start();
            $_SESSION['user'] = $user->toArray();

            return $response->withHeader('Location', '/')
                ->withStatus(302);
        } catch (\Exception $e) {
            return $response->withHeader('Location', '/auth?error=' . urlencode($e->getMessage()))
                ->withStatus(302);
        }
    }

    public function register(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = $request->getParsedBody();

        try {
            $user = $this->authService->register($data);

            session_start();
            $_SESSION['user'] = $user->toArray();

            return $response->withHeader('Location', '/')
                ->withStatus(302);
        } catch (\Exception $e) {
            return $response->withHeader('Location', '/auth?error=' . urlencode($e->getMessage()))
                ->withStatus(302);
        }
    }

    public function logout(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        session_start();
        session_destroy();

        return $response->withHeader('Location', '/auth')
            ->withStatus(302);
    }
}
