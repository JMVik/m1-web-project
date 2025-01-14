<?php
namespace TodosAPI\Middlewares;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Dotenv\Dotenv;
use Slim\Psr7\Response;

class AuthMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
        $dotenv->load();
        // Check if user is authenticated via session (web)
        if (isset($_SESSION['user'])) {
            return $handler->handle($request);
        }

        // Check if user is authenticated via token (API)
        $token = $request->getHeaderLine('Authorization'); // Token from header
        $validToken = $_ENV['API_TOKEN'] ?? 'default-token'; // Load from .env

        if ($token && $token === $validToken) {
            return $handler->handle($request);
        }

        // If neither session nor token is valid, return error for API or redirect for web
        $response = new Response();

        // Differentiate between web and API responses
        $acceptHeader = $request->getHeaderLine('Accept');
        if (str_contains($acceptHeader, 'application/json')) {
            // API response for unauthorized
            $response->getBody()->write(json_encode(['error' => 'Unauthorized access']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }

        // Web response for unauthorized (redirect)
        return $response->withHeader('Location', '/auth')->withStatus(302);
    }

    
}