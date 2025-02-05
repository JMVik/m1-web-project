<?php
namespace Tests\Controllers;

use PHPUnit\Framework\TestCase;
use TodosAPI\Controllers\CommentController;
use TodosAPI\Services\ICommentService;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Psr7\Response;

class CommentControllerTest extends TestCase
{
    private CommentController $commentController;
    private $mockService;

    protected function setUp(): void
    {
        // Mock the comment service
        $this->mockService = $this->createMock(ICommentService::class);
        $this->commentController = new CommentController($this->mockService);
    }

    public function testCreateValidComment(): void
    {
        $data = ['comment' => 'This is a valid comment'];
        $args = ['taskId' => 1];
        $_SESSION['user']['id'] = 2;

        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockRequest->method('getParsedBody')->willReturn($data);

        $mockResponse = new Response();

        $expectedComment = [
            'id' => 123,
            'task_id' => 1,
            'created_by' => 2,
            'created' => $this->anything(),
            'comment' => 'This is a valid comment',
        ];

        $this->mockService->method('post')
            ->willReturn($expectedComment);

        $response = $this->commentController->post($mockRequest, $mockResponse, $args);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('This is a valid comment', (string) $response->getBody());
    }

    public function testCreateCommentWithEmptyBodyReturnsError(): void
    {
        $data = ['comment' => ''];
        $args = ['taskId' => 1];
        $_SESSION['user']['id'] = 2;

        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockRequest->method('getParsedBody')->willReturn($data);

        $mockResponse = new Response();

        $this->mockService->method('post')->willThrowException(new \Exception('Le commentaire ne peut pas être vide'));

        $response = $this->commentController->post($mockRequest, $mockResponse, $args);

        $this->assertEquals(400, $response->getStatusCode());
        $this->assertStringContainsString('Le commentaire ne peut pas être vide', (string) $response->getBody());
    }
}
