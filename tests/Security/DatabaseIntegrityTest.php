<?php

use PHPUnit\Framework\TestCase;

final class DatabaseIntegrityTest extends TestCase
{
    private PDO $db;

    protected function setUp(): void
    {
        $this->db = DataBase::connection();
    }

    public function testUsersCannotUseNonexistentRole(): void
    {
        $this->expectException(PDOException::class);

        $stmt = $this->db->prepare(
            'INSERT INTO USERS
            (rol_code, user_code, user_name, user_lastname,
             user_id, user_email, user_pass, user_state)
             VALUES
            (999999, 999999, :name, :lastname,
             :id, :email, :pass, 1)'
        );

        $stmt->execute([
            'name' => 'Invalid',
            'lastname' => 'Role',
            'id' => 'INVALID-ROLE',
            'email' => 'invalid-role@test.local',
            'pass' => sha1('Test12345!')
        ]);
    }

    public function testUsersTableHasRequiredColumns(): void
    {
        $stmt = $this->db->query('DESCRIBE USERS');

        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ([
            'rol_code',
            'user_code',
            'user_name',
            'user_lastname',
            'user_id',
            'user_email',
            'user_pass',
            'user_state'
        ] as $column) {
            $this->assertContains($column, $columns);
        }
    }

    public function testRequiredRolesExist(): void
    {
        $stmt = $this->db->query(
            "SELECT rol_name FROM ROLES
             WHERE rol_name IN ('admin', 'person', 'customer', 'seller')"
        );

        $roles = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $this->assertCount(4, $roles);

        foreach (['admin', 'person', 'customer', 'seller'] as $role) {
            $this->assertContains($role, $roles);
        }
    }
}