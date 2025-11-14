<?php

namespace App\Controllers;

use App\Models\Log;
use App\Providers\View;

class DashboardController
{
  public function index()
  {
    $logModel = new Log();


    $logs = $logModel->selectAllLogs();


    return View::render('admin/dashboard', [
      'logs' => $logs
    ]);
  }
}
