<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Core\Forms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    /** Form and live result (GET, nothing is stored). */
    public function index(Request $request): View
    {
        return view('receipt', ['f' => Forms::receipt($request->query('items'))]);
    }

    /** Store the calculated receipt in the history. */
    public function save(Request $request): RedirectResponse
    {
        $f = Forms::receipt($request->input('items'));

        if ($f['result'] === null) {
            return redirect()->route('receipt', ['items' => $request->input('items')]);
        }

        Record::create([
            'type'    => 'receipt',
            'label'   => count($f['result']['items']) . ' barang',
            'total'   => $f['result']['total'],
            'payload' => $f['result'],
        ]);

        return redirect()->route('history')->with('status', 'Struk disimpan.');
    }
}
