<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمواعيد extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetمواعيد()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مواعيد')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'مواعيد 1']]);

        $result = $this->getمواعيد();
        $this->assertEquals([['id' => 1, 'name' => 'مواعيد 1']], $result);
    }

    public function testPostمواعيد()
    {
        $data = ['name' => 'مواعيد 2'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مواعيد (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(2);

        $result = $this->postمواعيد($data);
        $this->assertEquals(2, $result);
    }

    public function testPutمواعيد()
    {
        $id = 1;
        $data = ['name' => 'مواعيد 1 updated'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مواعيد SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->putمواعيد($id, $data);
        $this->assertEquals(true, $result);
    }

    public function testDeleteمواعيد()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مواعيد WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->deleteمواعيد($id);
        $this->assertEquals(true, $result);
    }

    private function getمواعيد()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM مواعيد');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function postمواعيد($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO مواعيد (name) VALUES (:name)');
        $stmt->bindParam(':name', $data['name']);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    private function putمواعيد($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE مواعيد SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    private function deleteمواعيد($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM مواعيد WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}