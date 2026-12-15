<?php

namespace app\controllers;

use app\services\AuditLogService;
use app\services\ActionService;

use app\models\AuditLog;
use app\models\Action;
use app\models\Utilisateur;
use app\services\UtilisateurService;
use Flight;

class AuditLogController
{
	protected AuditLogService $auditLogService;
    protected ActionService $actionService;
    protected UtilisateurService $utilisateurService;

	public function __construct()
	{
		$this->auditLogService = new AuditLogService(new AuditLog(Flight::db()), new Action(Flight::db()));
        $this->actionService = new ActionService(new Action(Flight::db()));
        $this->utilisateurService = new UtilisateurService(new Utilisateur(Flight::db()));
	}

	public function index()
	{
        $filters = $this->auditLogService->normalizeFilters($_GET);

        $total = $this->auditLogService->countAll($filters);
        $totalPages = max(1, (int) ceil($total / 10));
        $page = min($totalPages, max(1, (int) ($_GET['page'] ?? 1)));

        $listAudit = $this->auditLogService->findAllWithPagination($page, 10, $filters);
        $listAction = $this->actionService->findAll();
        $listUser = $this->utilisateurService->findAll();

        return Flight::render('dashboard/journal', [
            'listAudit' => $listAudit,
            'listAction' => $listAction,
            'listUser' => $listUser,
            'filters' => $filters,
            'total' => $total,
            'pageCourante' => $page,
            'totalPages' => $totalPages,
        ]);
	}

}