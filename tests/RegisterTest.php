<?php

namespace Tests;

use PHPUnit\Framework\TestCase;

class RegisterTest extends TestCase
{
    public function testRegisterWithValidData(): void
    {
        // Simulate user registration
        $username = "newuser";
        $email = "newuser@example.com";
        $password = "password123";

        $registered = !empty($username) && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6;

        $this->assertTrue($registered, "User should be able to register with valid data.");
    }

    public function testRegisterWithInvalidEmail(): void
    {
        $username = "newuser";
        $email = "invalid-email";
        $password = "password123";

        $registered = !empty($username) && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6;

        $this->assertFalse($registered, "Registration should fail with invalid email.");
    }

    public function testRegisterWithShortPassword(): void
    {
        $username = "newuser";
        $email = "newuser@example.com";
        $password = "123";

        $registered = !empty($username) && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6;

        $this->assertFalse($registered, "Registration should fail if password is too short.");
    }
}
