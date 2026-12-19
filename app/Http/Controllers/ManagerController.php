<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function dashboard(Request $request)
    {
        return app(SuperController::class)->index($request);
    }

    public function approvals(Request $request)
    {
        return app(SuperController::class)->index($request);
    }
}
