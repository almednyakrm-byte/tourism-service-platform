<?php

namespace App\Tests\Unit\Auth;

use PHPUnit\Framework\TestCase;
use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    /**
     * @var AuthService
     */
    private $authService;

    /**
     * @var AuthRepository|MockInterface|LegacyMockInterface
     */
    private $authRepository;

    protected function setUp(): void
    {
        $this->authRepository = Mockery::mock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);
    }

    public function testLoginSuccess()
    {
        // Mock login method to return a valid user
        $this->authRepository->shouldReceive('login')->andReturn(new User('john', 'password'));

        // Call login method on AuthService
        $user = $this->authService->login('john', 'password');

        // Assert that the user is logged in successfully
        $this->assertInstanceOf(User::class, $user);
        $this->assertTrue($user->isLoggedIn());
    }

    public function testLoginFailure()
    {
        // Mock login method to return null (invalid credentials)
        $this->authRepository->shouldReceive('login')->andReturn(null);

        // Call login method on AuthService
        $user = $this->authService->login('john', 'wrongpassword');

        // Assert that the user is not logged in
        $this->assertNull($user);
    }

    public function testRegisterSuccess()
    {
        // Mock register method to return a new user
        $this->authRepository->shouldReceive('register')->andReturn(new User('john', 'password'));

        // Call register method on AuthService
        $user = $this->authService->register('john', 'password');

        // Assert that the user is registered successfully
        $this->assertInstanceOf(User::class, $user);
        $this->assertTrue($user->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        // Mock register method to throw an exception (invalid email)
        $this->authRepository->shouldReceive('register')->andThrow(new \Exception('Invalid email'));

        // Call register method on AuthService
        $this->expectException(\Exception::class);
        $this->authService->register('john', 'password');
    }
}


This test file covers the following scenarios:

1. Successful login with valid credentials.
2. Failed login with invalid credentials.
3. Successful registration with valid credentials.
4. Failed registration with invalid email.

Each test method uses Mockery to mock the `AuthRepository` class and sets up expectations for the `login` and `register` methods. The test then calls the corresponding method on the `AuthService` class and asserts the expected outcome using `assertEquals` and `assertTrue`.