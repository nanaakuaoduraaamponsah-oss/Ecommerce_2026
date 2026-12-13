<?php
declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        view('home', [
            'title' => 'Quick Bites',
            'wheel' => array_slice(Product::allAvailable(), 0, 8),
        ]);
    }
}