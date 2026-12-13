<?php

namespace app\controllers;

use app\services\DashboardService;
use Flight;

class DashboardController
{
    private DashboardService $service;

    public function __construct(DashboardService $service)
    {
        $this->service = $service;
    }

    /**
     * GET /dashboard?periode=30j
     * GET /dashboard?periode=personnalise&debut=2026-12-01&fin=2026-12-11
     */
    public function index(): void
    {
        $query = Flight::request()->query;

        $periode = isset($query['periode']) ? (string) $query['periode'] : null;
        $debut = isset($query['debut']) ? (string) $query['debut'] : null;
        $fin = isset($query['fin']) ? (string) $query['fin'] : null;

        Flight::render('dashboard/dashboard', $this->service->getDashboard($periode, $debut, $fin));
    }
}