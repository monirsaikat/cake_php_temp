<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class User extends Entity
{
    protected array $_accessible = [
        'name'     => true,
        'email'    => true,
        'password' => true,
        'created'  => true,
        'modified' => true,
    ];

    protected array $_hidden = ['password'];

    protected function _setPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}
