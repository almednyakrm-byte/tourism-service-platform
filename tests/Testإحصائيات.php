<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testإحصائيات extends TestCase
{
    private PDO|MockObject $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    public function testGetإحصائيات(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'إحصائيات']]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM إحصائيات WHERE id = :id')
            ->willReturn($stmt);

        $result = $this->getإحصائيات(1);
        $this->assertEquals([['id' => 1, 'name' => 'إحصائيات']], $result);
    }

    public function testPostإحصائيات(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['name' => 'إحصائيات']);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO إحصائيات (name) VALUES (:name)')
            ->willReturn($stmt);

        $result = $this->postإحصائيات('إحصائيات');
        $this->assertEquals(1, $result);
    }

    public function testPutإحصائيات(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1, 'name' => 'إحصائيات']);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE إحصائيات SET name = :name WHERE id = :id')
            ->willReturn($stmt);

        $result = $this->putإحصائيات(1, 'إحصائيات');
        $this->assertEquals(1, $result);
    }

    public function testDeleteإحصائيات(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM إحصائيات WHERE id = :id')
            ->willReturn($stmt);

        $result = $this->deleteإحصائيات(1);
        $this->assertEquals(1, $result);
    }

    private function getإحصائيات(int $id): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM إحصائيات WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    private function postإحصائيات(string $name): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO إحصائيات (name) VALUES (:name)');
        $stmt->execute(['name' => $name]);
        return $stmt->rowCount();
    }

    private function putإحصائيات(int $id, string $name): int
    {
        $stmt = $this->pdo->prepare('UPDATE إحصائيات SET name = :name WHERE id = :id');
        $stmt->execute(['id' => $id, 'name' => $name]);
        return $stmt->rowCount();
    }

    private function deleteإحصائيات(int $id): int
    {
        $stmt = $this->pdo->prepare('DELETE FROM إحصائيات WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount();
    }
}