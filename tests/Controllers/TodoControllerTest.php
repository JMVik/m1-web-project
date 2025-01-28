<?php

namespace Tests\Controllers;

use PHPUnit\Framework\TestCase;
use Slim\Views\Twig;
use TodosAPI\Controllers\TodoController;
use TodosAPI\Services\ITodoService;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Response;

class TodoControllerTest extends TestCase
{
    private $mockService;
    private $todoController;

    protected function setUp(): void
    {
        $this->mockService = $this->createMock(ITodoService::class);
        $this->todoController = new TodoController($this->mockService);
    }

    public function testCreateTodo()
    {
        $data = ['title' => 'New Todo', 'description' => 'Test'];
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockRequest->method('getParsedBody')->willReturn($data);
        $_SESSION['user'] = ['id' => 1];

        $mockResponse = new Response();
        $this->mockService->method('createTodo')->willReturn(['id' => 1, 'title' => 'New Todo']);

        $response = $this->todoController->create($mockRequest, $mockResponse);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('New Todo', (string)$response->getBody());
    }

    public function testShowTodo()
    {
        $todo = ['id' => 1, 'title' => 'Test Todo', 'assigned_to' => 1, 'created_by' => 1];
        $_SESSION['user'] = ['id' => 1];

        $mockTwig = $this->createMock(Twig::class);
        $mockTwig->expects($this->once())
            ->method('render')
            ->willReturn(new Response());

        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockRequest->method('getAttribute')
            ->with('view')
            ->willReturn($mockTwig);

        $this->mockService->method('getTodoById')->willReturn($todo);

        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockResponse->method('withHeader')->willReturnSelf();

        $response = $this->todoController->show($mockRequest, $mockResponse, ['id' => 1]);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
