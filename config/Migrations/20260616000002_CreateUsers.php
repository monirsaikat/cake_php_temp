<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUsers extends BaseMigration
{
    public function up(): void
    {
        $table = $this->table('users');
        $table
            ->addColumn('name', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('email', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
            ->addIndex(['email'], ['unique' => true])
            ->create();

        // Default admin: admin@nexus.app / admin123
        $this->table('users')->insert([
            [
                'name'     => 'Tariq Khan',
                'email'    => 'admin@nexus.app',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'created'  => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
        ])->saveData();
    }

    public function down(): void
    {
        $this->table('users')->drop()->save();
    }
}
