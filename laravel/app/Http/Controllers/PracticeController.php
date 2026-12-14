<?php

namespace App\Http\Controllers;

use Core\Forms;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PracticeController extends Controller
{
    public function index(Request $request): View
    {
        return view('practice', ['f' => Forms::practice($request->query())]);
    }
}
