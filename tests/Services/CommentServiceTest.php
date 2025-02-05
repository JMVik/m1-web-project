<?php
namespace Tests\Services;

use PHPUnit\Framework\TestCase;
use TodosAPI\Repositories\Comment\ICommentRepository;
use TodosAPI\Services\CommentService;

class CommentServiceTest extends TestCase
{
    private CommentService $commentService;
    private $mockRepository;

    protected function setUp(): void
    {
        // Mock the repository
        $this->mockRepository = $this->createMock(ICommentRepository::class);
        $this->commentService = new CommentService($this->mockRepository);
    }

    public function testCreateValidComment(): void
    {
        $data = [
            'task_id' => 1,
            'created_by' => 2,
            'comment' => 'This is a valid comment',
        ];

        // Mock the repository behavior
        $this->mockRepository->method('post')->willReturn(123);
        $this->mockRepository->method('get')->willReturn(array_merge($data, ['id' => 123]));

        $result = $this->commentService->post($data);

        $this->assertEquals(123, $result['id']);
        $this->assertEquals('This is a valid comment', $result['comment']);
    }

    public function testCreateEmptyCommentThrowsException(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Le commentaire ne peut pas être vide');

        $data = [
            'task_id' => 1,
            'created_by' => 2,
            'comment' => '',
        ];

        $this->commentService->post($data);
    }
}
