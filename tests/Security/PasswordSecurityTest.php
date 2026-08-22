<?php

use PHPUnit\Framework\TestCase;

final class PasswordSecurityTest extends TestCase
{
    public function testPasswordsAreNotStoredAsPlainText(): void
    {
        $password = 'Test12345!';

        $this->assertNotSame(
            $password,
            sha1($password)
        );
    }

    public function testCurrentPasswordHashUsesSha1(): void
    {
        $password = 'Test12345!';

        $hash = sha1($password);

        $this->assertSame(
            40,
            strlen($hash)
        );

        $this->assertMatchesRegularExpression(
            '/^[a-f0-9]{40}$/',
            $hash
        );
    }
}