<?php

use PHPUnit\Framework\TestCase;

final class UserTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User();
    }

    /**
     * @dataProvider userAttributesProvider
     */
    public function testUserAttributes(string $attribute, $value, string $getter, string $setter): void
    {
        $this->user->$setter($value);

        $this->assertSame($value, $this->user->$getter());
    }

    public function userAttributesProvider(): array
    {
        return [
            'rol code' => ['rol_code', 1, 'getRolCode', 'setRolCode'],
            'rol name' => ['rol_name', 'admin', 'getRolName', 'setRolName'],
            'user code' => ['user_code', 12345, 'getUserCode', 'setUserCode'],
            'user name' => ['user_name', 'Samuel', 'getUserName', 'setUserName'],
            'last name' => ['user_lastname', 'Del Rio', 'getUserLastName', 'setUserLastName'],
            'identification' => ['user_id', '123456789', 'getUserId', 'setUserId'],
            'email' => ['user_email', 'test@example.com', 'getUserEmail', 'setUserEmail'],
            'password' => ['user_pass', 'Test123!', 'getUserPass', 'setUserPass'],
            'state' => ['user_state', 1, 'getUserState', 'setUserState'],
        ];
    }

    public function testTwoParameterConstructorStoresCredentials(): void
    {
        $user = new User(
            'test@example.com',
            'Test123!'
        );

        $this->assertSame(
            'test@example.com',
            $user->getUserEmail()
        );

        $this->assertSame(
            'Test123!',
            $user->getUserPass()
        );
    }

    public function testNineParameterConstructorBuildsCompleteProfile(): void
    {
        $user = new User(
            1,
            'admin',
            99,
            'Samuel',
            'Del Rio',
            '123456',
            'samuel@test.com',
            'Test123!',
            1
        );

        $this->assertSame(1, $user->getRolCode());
        $this->assertSame('admin', $user->getRolName());
        $this->assertSame(99, $user->getUserCode());
        $this->assertSame('Samuel', $user->getUserName());
        $this->assertSame('Del Rio', $user->getUserLastName());
        $this->assertSame('123456', $user->getUserId());
        $this->assertSame('samuel@test.com', $user->getUserEmail());
        $this->assertSame('Test123!', $user->getUserPass());
        $this->assertSame(1, $user->getUserState());
    }
}