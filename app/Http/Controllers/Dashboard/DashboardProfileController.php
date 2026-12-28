<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Inertia\Response;

class DashboardProfileController extends Controller
{
    public function edit(): Response
    {
        return inertia('dashboard/profile/edit');
    }
}
