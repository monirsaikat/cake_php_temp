<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

class ProductsController extends AppController
{
    public function index(): void
    {
        $products = $this->fetchTable('Products')
            ->find()
            ->orderByDesc('Products.id')
            ->all();

        $this->set(compact('products'));
    }

    public function add(): Response
    {
        $this->request->allowMethod(['post']);

        $table   = $this->fetchTable('Products');
        $product = $table->newEmptyEntity();
        $product = $table->patchEntity($product, $this->request->getData());

        $saved = $table->save($product);

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'success' => (bool)$saved,
                'product' => $saved ? $saved->toArray() : null,
                'errors'  => $product->getErrors(),
            ]));
    }

    public function edit(int $id): Response
    {
        $table   = $this->fetchTable('Products');
        $product = $table->get($id);

        if ($this->request->is('get')) {
            return $this->response
                ->withType('application/json')
                ->withStringBody(json_encode($product->toArray()));
        }

        $this->request->allowMethod(['post']);

        $product = $table->patchEntity($product, $this->request->getData());
        $saved   = $table->save($product);

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'success' => (bool)$saved,
                'product' => $saved ? $saved->toArray() : null,
                'errors'  => $product->getErrors(),
            ]));
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $table   = $this->fetchTable('Products');
        $product = $table->get($id);
        $success = $table->delete($product);

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode(['success' => $success]));
    }
}
