<?php

namespace App\Auth;

use Framework\Auth\SessionAuthenticator;
use Framework\Core\App;
use Framework\Core\IIdentity;
use Framework\DB\Connection;

class DatabaseAuthenticator extends SessionAuthenticator
{
    public function __construct(App $app)
    {
        parent::__construct($app);
    }

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $statement = Connection::getInstance()->prepare(
            'SELECT id, username, password_hash, role FROM users WHERE username = ?'
        );
        $statement->execute([$username]);
        $row = $statement->fetch(\PDO::FETCH_ASSOC);

        if ($row === false || !password_verify($password, (string)$row['password_hash'])) {
            return null;
        }

        return new UserIdentity((int)$row['id'], (string)$row['username'], (string)$row['role']);
    }
}
