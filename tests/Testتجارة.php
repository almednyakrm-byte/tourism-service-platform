<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class Testتجارة extends TestCase
{
    private $pdo;
    private $request;
    private $response;
    private $stream;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
        $this->stream = $this->createMock(StreamInterface::class);
    }

    public function testGetAllتجارة()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM تجارة')
            ->willReturn($this->createMock(\PDOStatement::class));

        $تجارةController = new تجارةController($this->pdo);
        $response = $تجارةController->getAllتجارة($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testGetتجارةById()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM تجارة WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $تجارةController = new تجارةController($this->pdo);
        $response = $تجارةController->getتجارةById($this->request, $this->response, $id);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testCreateتجارة()
    {
        $data = ['name' => 'test', 'description' => 'test'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO تجارة (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $تجارةController = new تجارةController($this->pdo);
        $response = $تجارةController->createتجارة($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testUpdateتجارة()
    {
        $id = 1;
        $data = ['name' => 'test', 'description' => 'test'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE تجارة SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $تجارةController = new تجارةController($this->pdo);
        $response = $تجارةController->updateتجارة($this->request, $this->response, $id);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testDeleteتجارة()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM تجارة WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $تجارةController = new تجارةController($this->pdo);
        $response = $تجارةController->deleteتجارة($this->request, $this->response, $id);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }
}