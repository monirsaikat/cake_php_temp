<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class ErrorController extends AppController
{
    public function initialize(): void
    {
        // Intentionally skip parent::initialize() to avoid loading
        // components and helpers that require a valid session/auth state.
    }

    public function beforeFilter(EventInterface $event): void
    {
        // Intentionally empty — bypasses AppController auth check so
        // error pages are always reachable without a session.
    }

    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);
        $this->viewBuilder()->setTemplatePath('Error');
    }
}
