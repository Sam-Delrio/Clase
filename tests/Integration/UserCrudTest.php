<?php

use PHPUnit\Framework\TestCase;

final class UserCrudTest extends TestCase
{
    private PDO $db;
    private int $userCode;
    private string $email;

    protected function setUp(): void
    {
        $this->db = DataBase::connection();

        $this->userCode = random_int(900000, 999999);
        $this->email = 'crud_' . $this->userCode . '@test.local';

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

    private function createUser(): void
    {
        $user = new User(
            1,
            $this->userCode,
            'CRUD',
            'Original',
            'CRUD-' . $this->userCode,
            $this->email,
            'Test12345!',
            1
        );

        $user->create_user();
    }

    public function testCreateUser(): void
    {
        $this->createUser();

        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM USERS WHERE user_code = :code'
        );

        $stmt->execute(['code' => $this->userCode]);

        $this->assertSame(1, (int)$stmt->fetchColumn());
    }

    public function testReadUserByCode(): void
    {
        $this->createUser();

        $user = (new User())->getuser_bycode($this->userCode);

        $this->assertSame(
            $this->userCode,
            (int)$user->getUserCode()
        );

        $this->assertSame(
            'CRUD',
            $user->getUserName()
        );
    }

    public function testUpdateUser(): void
    {
        $this->createUser();

        $user = new User(
            1,
            $this->userCode,
            'CRUD Updated',
            'Modified',
            'UPDATED-' . $this->userCode,
            $this->email,
            'NewPassword123!',
            1
        );

        $user->update_user();

        $result = (new User())->getuser_bycode($this->userCode);

        $this->assertSame(
            'CRUD Updated',
            $result->getUserName()
        );

        $this->assertSame(
            'Modified',
            $result->getUserLastName()
        );

        $this->assertSame(
            'UPDATED-' . $this->userCode,
            $result->getUserId()
        );
    }

    public function testDeleteUser(): void
    {
        $this->createUser();

        (new User())->delete_user($this->userCode);

        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM USERS WHERE user_code = :code'
        );

        $stmt->execute(['code' => $this->userCode]);

        $this->assertSame(
            0,
            (int)$stmt->fetchColumn()
        );
    }

    public function testUserLifecycleCreateReadUpdateDelete(): void
    {
        $this->createUser();

        $user = (new User())->getuser_bycode($this->userCode);

        $this->assertSame(
            'CRUD',
            $user->getUserName()
        );

        $user->setUserName('Lifecycle Updated');
        $user->setUserLastName('Lifecycle');
        $user->setUserId('LIFE-' . $this->userCode);

        $user->update_user();

        $updated = (new User())->getuser_bycode($this->userCode);

        $this->assertSame(
            'Lifecycle Updated',
            $updated->getUserName()
        );

        (new User())->delete_user($this->userCode);

        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM USERS WHERE user_code = :code'
        );

        $stmt->execute(['code' => $this->userCode]);

        $this->assertSame(
            0,
            (int)$stmt->fetchColumn()
        );
    }
}