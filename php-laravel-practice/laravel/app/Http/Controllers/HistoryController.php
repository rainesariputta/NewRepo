<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(): View
    {
        return view('history', ['records' => Record::latest()->limit(50)->get()]);
    }
}
