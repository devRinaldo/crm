<?php

namespace App\Controllers;

use App\Repositories\ClientRepository;
use App\Repositories\ProductRepository;
use App\Repositories\QuoteRepository;

class DashboardController extends Controller
{
    public function __construct(private ClientRepository $clients, private ProductRepository $products, private QuoteRepository $quotes, array $config)
    {
        parent::__construct($config);
    }

    public function index(): void
    {
        $recentQuotes = array_slice($this->quotes->all(), 0, 5);

        $this->render('dashboard/index', [
            'clientsCount' => $this->clients->count(),
            'productsCount' => $this->products->count(),
            'quotesCount' => $this->quotes->count(),
            'recentQuotes' => $recentQuotes,
        ]);
    }
}
