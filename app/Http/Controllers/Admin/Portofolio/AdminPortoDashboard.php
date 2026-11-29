<?php

namespace App\Http\Controllers\Admin\Portofolio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminPortoDashboard extends Controller
{
    public function index()
    {
        return view('admin.portofolio.admin-porto-dashboard');
    }
}
