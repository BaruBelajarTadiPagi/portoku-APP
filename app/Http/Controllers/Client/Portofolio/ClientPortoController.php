<?php

namespace App\Http\Controllers\Client\Portofolio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientPortoController extends Controller
{
    public function index()
    {
        return view('client.portofolio.porto-homepage');
    }
}
