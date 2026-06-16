<?php
declare(strict_types=1);

namespace App\Controller;

class UsersController extends AppController
{
    public function login(): void
    {
        $this->viewBuilder()->setLayout('auth');

        if ($this->request->is('post')) {
            $email    = (string)$this->request->getData('email');
            $password = (string)$this->request->getData('password');

            /** @var \App\Model\Entity\User|null $user */
            $user = $this->fetchTable('Users')
                ->findByEmail($email)
                ->first();

            if ($user && password_verify($password, $user->password)) {
                $this->request->getSession()->write('Auth.user', [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ]);
                $this->redirect('/');
                return;
            }

            $this->set('loginError', 'Invalid email or password.');
        }
    }

    public function logout(): void
    {
        $this->request->getSession()->destroy();
        $this->redirect(['action' => 'login']);
    }
}
