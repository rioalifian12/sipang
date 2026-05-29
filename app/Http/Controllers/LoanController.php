<?php

namespace App\Http\Controllers;

use App\Exports\LoanExport;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Loan::latest();

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->user()->id);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('loan_code', 'LIKE', '%' . $search . '%')
                    ->orWhere('status', 'LIKE', '%' . $search . '%');

                $q->orWhereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'LIKE', '%' . $search . '%');
                });
            });
        }

        $loans = $query->paginate(10)->withQueryString();

        return view('dashboard.loan.index', [
            'title' => 'Peminjaman',
            'search' => $search,
            'loans' => $loans
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $search = $request->input('search');

        $query = Item::with('category')->latest();

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('item_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('brand', 'LIKE', '%' . $search . '%')
                    ->orWhere('item_code', 'LIKE', '%' . $search . '%');

                $q->orWhereHas('category', function($categoryQuery) use ($search) {
                    $categoryQuery->where('category_name', 'LIKE', '%' . $search . '%');
                });
            });
        }

        $items = $query->paginate(10)->withQueryString();

        return view('dashboard.loan.create', [
            'title' => 'Tambah Peminjaman',
            'search' => $search,
            'items' => $items,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'loan_date' => 'required|date',
            'item_id' => 'required|array|min:1',
            'item_id.*' => 'exists:items,id'
        ]);

        do {
            $randomNumber = rand(1, 99999);

            $formattedRandom = str_pad($randomNumber, 5, '0', STR_PAD_LEFT);

            $newLoanCode = 'PJM-' . $formattedRandom;

        } while (Loan::where('loan_code', $newLoanCode)->exists());

        $loan = Loan::create([
            'user_id' => Auth::id(),
            'loan_code' => $newLoanCode,
            'loan_date' => $validatedData['loan_date'],
        ]);

        $loanDetails = [];
        foreach ($validatedData['item_id'] as $itemId) {
            $loanDetails[] = [
                'loan_id' => $loan->id,
                'item_id' => $itemId,
            ];
        }
        LoanDetail::insert($loanDetails);

        return redirect('/dashboard/loans')->with('success', 'Peminjaman berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Loan $loan)
    {
        return view('dashboard.loan.show',[
            'title' => 'Detail Peminjaman',
            'loan' => $loan,
            'loanDetail' => LoanDetail::with('item')->where('loan_id', $loan->id)->get()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loan $loan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('dashboard.loan.edit', [
            'title' => 'Edit Peminjaman',
            'loan' => $loan,
            'loan_detail' => LoanDetail::where('loan_id', $loan->id)->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Loan $loan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
        $validatedData = $request->validate([
            'return_date' => 'nullable|date',
            'status' => 'in:pending,disetujui,ditolak,selesai',
            'item_id' => 'array',
            'item_id.*' => 'exists:items,id',
            'return_condition' => 'array',
            'return_condition.*' => 'in:bagus,rusak'
        ]);

        $status = $validatedData['status'];

        $itemIds = LoanDetail::where('loan_id', $loan->id)->pluck('item_id')->toArray();

        if ($status === 'ditolak') {
            $loan->update(['status' => 'ditolak']);
        } elseif ($status === 'disetujui') {
                $loan->update(['status' => 'disetujui']);

                Item::whereIn('id', $itemIds)->update([
                'status' => 'dipinjam'
            ]);
        } elseif ($status === 'selesai') {
            $returnDate = $validatedData['return_date'] ?? now()->format('Y-m-d');

            $loan->update([
                'status' => 'selesai',
                'return_date' => $returnDate
            ]);

            if (isset($validatedData['item_id'])) {
                $goodItems = [];
                $damagedItems = [];

                foreach ($validatedData['item_id'] as $key => $itemId) {
                    $condition = $validatedData['return_condition'][$key] ?? 'bagus';

                    LoanDetail::where('loan_id', $loan->id)
                        ->where('item_id', $itemId)
                        ->update([
                            'return_condition' => $condition,
                        ]);

                    if ($condition === 'bagus') {
                        $goodItems[] = $itemId;
                    } else {
                        $damagedItems[] = $itemId;
                    }

                    if (!empty($goodItems)) {
                        Item::whereIn('id', $goodItems)->update([
                            'condition' => 'bagus',
                            'status' => 'tersedia'
                        ]);
                    }

                    if (!empty($damagedItems)) {
                        Item::whereIn('id', $damagedItems)->update([
                            'condition' => 'rusak',
                            'status' => 'diperbaiki'
                        ]);
                    }
                }
            }
        }

        return redirect('/dashboard/loans')->with('success', 'Peminjaman berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $loan->destroy($loan->id);
    }

    public function export()
    {
        return Excel::download(new LoanExport, 'loans-' . now()->format('Ymd') . '.xlsx');
    }

}
