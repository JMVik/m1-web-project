<?php

namespace TodosAPI\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Views\Twig;
use TodosAPI\Middlewares\ToastMessage;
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
        return $this->renderView($request, $response);
    }

    public function login(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = $request->getParsedBody();

        try {
            $user = $this->authService->login($data['email'], $data['password']);

            if (!$user) {
                ToastMessage::set('error', 'Email ou mot de passe incorrect');
                return $this->renderView($request, $response, 400);
            }

            $_SESSION['user'] = $user->toArray();

            ToastMessage::set('success', 'Connexion réussie');
            return $response->withHeader('Location', '/')
                ->withStatus(302);
        } catch (\Exception $e) {
            ToastMessage::set('error', $e->getMessage());
            return $this->renderView($request, $response, 400);
        }
    }

    public function register(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = $request->getParsedBody();

        try {
            $user = $this->authService->register($data);

            $_SESSION['user'] = $user->toArray();

            ToastMessage::set('success', 'Inscription réussie');
            return $response->withHeader('Location', '/')
                ->withStatus(302);
        } catch (\Exception $e) {
            ToastMessage::set('error', $e->getMessage());
            return $this->renderView($request, $response, 400);
        }
    }

    public function logout(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        session_destroy();
        session_start();

        ToastMessage::set('success', 'Déconnexion réussie');
        return $response->withHeader('Location', '/auth')
            ->withStatus(302);
    }

    private function renderView(ServerRequestInterface $request, ResponseInterface $response, int $codeStatus = 0): ResponseInterface
    {
        if ($codeStatus != 0)
        {
            $response = $response->withStatus($codeStatus);
        }
        $view = Twig::fromRequest($request);
        return $view->render($response, 'auth.twig', [
            'title' => 'Connexion/Inscription',
            'error' => ToastMessage::get('error'),
            'success' => ToastMessage::get('success')
        ]);
    }
}
