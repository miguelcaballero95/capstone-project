<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Inertia\Response;

class DashboardApplicationController extends Controller
{
    public function index(): Response {
        return inertia('dashboard/applications/index');
    }
}
