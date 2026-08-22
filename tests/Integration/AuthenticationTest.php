<?php

use PHPUnit\Framework\TestCase;

final class AuthenticationTest extends TestCase
{
    private PDO $db;
    private int $userCode;
    private string $email;
    private string $password = 'Test12345!';

    protected function setUp(): void
    {
        $this->db = DataBase::connection();

        $this->userCode = random_int(900000, 999999);
        $this->email = 'auth_' . $this->userCode . '@test.local';

        $stmt = $this->db->prepare(
            'DELETE FROM USERS
             WHERE user_code = :code OR user_email = :email'
        );

        $stmt->execute([
            'code' => $this->userCode,
            'email' => $this->email
        ]);
    }

    protected function tearDown(): void
    {
        $stmt = $this->db->prepare(
            'DELETE FROM USERS
             WHERE user_code = :code OR user_email = :email'
        );

        $stmt->execute([
            'code' => $this->userCode,
            'email' => $this->email
        ]);
    }

    private function createUser(int $state = 1): void
    {
        $user = new User(
            1,
            $this->userCode,
            'Authentication',
            'Test',
            'AUTH-' . $this->userCode,
            $this->email,
            $this->password,
            $state
        );

        $user->create_user();
    }

    public function testValidCredentialsAreAccepted(): void
    {
        $this->createUser(1);

        $result = (new User(
            $this->email,
            $this->password
        ))->login();

        $this->assertNotFalse($result);
        $this->assertSame($this->email, $result->getUserEmail());
        $this->assertSame(1, (int)$result->getUserState());
    }

    public function testInvalidPasswordIsRejected(): void
    {
        $this->createUser(1);

        $result = (new User(
            $this->email,
            'WrongPassword123!'
        ))->login();

        $this->assertFalse($result);
    }

    public function testNonexistentUserIsRejected(): void
    {
        $result = (new User(
            'does-not-exist@test.local',
            $this->password
        ))->login();

        $this->assertFalse($result);
    }

    public function testInactiveUserIsRejected(): void
    {
        $this->createUser(0);

        $result = (new User(
            $this->email,
            $this->password
        ))->login();

        $this->assertFalse($result);
    }

    /**
     * @dataProvider maliciousEmailProvider
     */
    public function testSqlInjectionInEmailIsRejected(
        string $maliciousEmail
    ): void {
        $this->createUser(1);

        $result = (new User(
            $maliciousEmail,
            $this->password
        ))->login();

        $this->assertFalse($result);
    }

    public function maliciousEmailProvider(): array
    {
        return [
            'classic injection' => ["' OR '1'='1"],
            'comment injection' => ["' OR 1=1 -- "],
            'union injection' => ["' UNION SELECT NULL -- "],
            'boolean injection' => ["admin@test.com' OR 1=1 -- "],
        ];
    }

    /**
     * @dataProvider maliciousPasswordProvider
     */
    public function testSqlInjectionInPasswordIsRejected(
        string $maliciousPassword
    ): void {
        $this->createUser(1);

        $result = (new User(
            $this->email,
            $maliciousPassword
        ))->login();

        $this->assertFalse($result);
    }

    public function maliciousPasswordProvider(): array
    {
        return [
            'classic injection' => ["' OR '1'='1"],
            'comment injection' => ["' OR 1=1 -- "],
            'union injection' => ["' UNION SELECT NULL -- "],
            'boolean injection' => ["password' OR 1=1 -- "],
        ];
    }

    /**
     * @dataProvider invalidCredentialsProvider
     */
    public function testInvalidCredentialsAreRejected(
        string $email,
        string $password
    ): void {
        $this->createUser(1);

        $result = (new User($email, $password))->login();

        $this->assertFalse($result);
    }

    public function invalidCredentialsProvider(): array
    {
        return [
            'empty email' => ['', 'Test12345!'],
            'empty password' => ['auth@test.local', ''],
            'both empty' => ['', ''],
            'unknown email' => ['unknown@test.local', 'Test12345!'],
        ];
    }
}