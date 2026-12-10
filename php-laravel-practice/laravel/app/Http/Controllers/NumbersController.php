<?php

namespace App\Http\Controllers;

use Core\Forms;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NumbersController extends Controller
{
    public function index(Request $request): View
    {
        return view('numbers', ['f' => Forms::numbers($request->query())]);
    }
}
