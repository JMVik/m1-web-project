<?php

namespace TodosAPI\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Views\Twig;
use TodosAPI\Services\IUserService;

class UserController
{
    private IUserService $authService;

    public function __construct(IUserService $authService)
    {
        $this->authService = $authService;
    }

    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $view = Twig::fromRequest($request);
        $queryParams = $request->getQueryParams();
        return $view->render($response, 'auth.twig', [
            'title' => 'Connexion/Inscription',
            'error' => $queryParams['error'] ?? null
        ]);
    }

    public function login(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = $request->getParsedBody();

        try {
            $user = $this->authService->login($data['email'], $data['password']);

            if (!$user) {
                return $response->withHeader('Location', '/auth?error=' . urlencode('Email ou mot de passe incorrect'))
                    ->withStatus(302);
            }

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
        session_destroy();

        return $response->withHeader('Location', '/auth')
            ->withStatus(302);
    }
}
