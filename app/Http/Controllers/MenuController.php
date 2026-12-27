<?php

namespace App\Http\Controllers;

use App\Models\Pizza;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $pizzas = Pizza::orderBy('id')->get();

        return view('menu.index', [
            'pizzas' => $pizzas,
        ]);
    }
}
