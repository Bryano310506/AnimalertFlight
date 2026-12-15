<?php

namespace app\controllers;

use app\services\AuditLogService;
use app\services\ActionService;

use app\models\AuditLog;
use app\models\Action;

use Flight;

class AuditLogController
{
	protected AuditLogService $auditLogService;
    protected ActionService $actionService;

	public function __construct()
	{
		$this->auditLogService = new AuditLogService(new AuditLog(Flight::db()), new Action(Flight::db()));
        $this->actionService = new ActionService(new Action(Flight::db()));
	}

	public function index()
	{
        $listAudit = $this->auditLogService->findAll();
        $listAction = $this->actionService->findAll();
		
        return Flight::render('admin/journal', ['listAudit' => $listAudit, 'listAction' => $listAction]);
	}

}
