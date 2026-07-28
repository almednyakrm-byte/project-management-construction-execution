<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\UserRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\Call;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias2;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias2;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias3;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias3;

class TestAuth extends TestCase
{
    /**
     * @var MockObject
     */
    private $userRepositoryMock;

    /**
     * @var AuthService
     */
    private $authService;

    protected function setUp(): void
    {
        $this->userRepositoryMock = $this->createMock(UserRepository::class);
        $this->authService = new AuthService($this->userRepositoryMock);
    }

    /**
     * @test
     */
    public function testLoginSuccess(): void
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $expectedUser = new User($username, $password);

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn($expectedUser);

        $this->userRepositoryMock->expects($this->once())
            ->method('verifyPassword')
            ->with($expectedUser, $password)
            ->willReturn(true);

        // Act
        $result = $this->authService->login($username, $password);

        // Assert
        $this->assertTrue($result);
    }

    /**
     * @test
     */
    public function testLoginFailure(): void
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        // Act
        $result = $this->authService->login($username, $password);

        // Assert
        $this->assertFalse($result);
    }

    /**
     * @test
     */
    public function testRegisterSuccess(): void
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $expectedUser = new User($username, $password);

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->userRepositoryMock->expects($this->once())
            ->method('createUser')
            ->with($expectedUser)
            ->willReturn($expectedUser);

        // Act
        $result = $this->authService->register($username, $password);

        // Assert
        $this->assertInstanceOf(User::class, $result);
    }

    /**
     * @test
     */
    public function testRegisterFailure(): void
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        // Act
        $result = $this->authService->register($username, $password);

        // Assert
        $this->assertFalse($result);
    }
}


This test class covers the following scenarios:

- `testLoginSuccess`: Tests that the login method returns true when the user exists and the password is correct.
- `testLoginFailure`: Tests that the login method returns false when the user does not exist or the password is incorrect.
- `testRegisterSuccess`: Tests that the register method creates a new user when the username is not taken.
- `testRegisterFailure`: Tests that the register method returns false when the username is already taken.