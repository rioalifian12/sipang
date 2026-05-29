<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\LoanDetail;

class ScannerController extends Controller
{
    public function index()
    {
        return view('dashboard.scanner.index', [
            'title' => 'Scanner Tracking Barang'
        ]);
    }

    public function showResult(string $item_code)
    {
        $item = Item::where('item_code', $item_code)->firstOrFail();

        $loan = LoanDetail::where('item_id', $item->id)
            ->whereHas('loan', function($query) {
                $query->where('status', 'disetujui');
            })
            ->with('loan.user')
            ->first();

        return view('dashboard.scanner.result', [
            'title' => 'Detail Tracking Barang',
            'item' => $item,
            'loan' => $loan
        ]);
    }
}
