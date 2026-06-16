<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;

class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->viewBuilder()->setLayout('admin');
        $this->viewBuilder()->addHelper('Paginator');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $controller = $this->request->getParam('controller');
        $action     = $this->request->getParam('action');

        // Login page is always public
        if ($controller === 'Users' && $action === 'login') {
            return;
        }

        if (!$this->request->getSession()->read('Auth.user')) {
            if ($this->request->is('ajax')) {
                $response = $this->response
                    ->withStatus(401)
                    ->withType('application/json')
                    ->withStringBody(json_encode(['success' => false, 'error' => 'Unauthenticated']));
                $event->setResult($response);
            } else {
                $event->setResult($this->redirect(['controller' => 'Users', 'action' => 'login']));
            }
            $event->stopPropagation();
        }
    }
}
