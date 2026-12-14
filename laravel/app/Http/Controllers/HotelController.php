<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Core\Forms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(Request $request): View
    {
        return view('hotel', ['f' => Forms::hotel($request->query('money'), $request->query('nights'))]);
    }

    /** Book one room the budget can afford. */
    public function book(Request $request): RedirectResponse
    {
        $f = Forms::hotel($request->input('money'), $request->input('nights'));
        $room = collect($f['analysis'] ?? [])->firstWhere('id', (int) $request->input('room_id'));

        if ($room === null || ! $room['affordable']) {
            return redirect()
                ->route('hotel', $request->only(['money', 'nights']))
                ->withErrors(['book' => 'Kamar tidak bisa dipesan dengan uang tersebut.']);
        }

        Record::create([
            'type'    => 'booking',
            'label'   => $room['name'] . ', ' . (int) $f['nights'] . ' malam',
            'total'   => $room['total'],
            'payload' => $room + ['money' => (int) $f['money'], 'nights' => (int) $f['nights']],
        ]);

        return redirect()->route('history')->with('status', 'Pemesanan disimpan.');
    }
}
