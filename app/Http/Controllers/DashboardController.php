<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index ()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $goodItems = Item::where('condition', 'bagus')->count();
            $damagedItems = Item::where('condition', 'rusak')->count();

            $availableItems = Item::where('status', 'tersedia')->count();
            $borrowedItems = Item::where('status', 'dipinjam')->count();
            $repairedItems = Item::where('status', 'diperbaiki')->count();

            $pendingLoans = Loan::where('status', 'pending')->count();
            $approvedLoans = Loan::where('status', 'disetujui')->count();
            $rejectedLoans = Loan::where('status', 'ditolak')->count();
            $completedLoans = Loan::where('status', 'selesai')->count();

            return view('dashboard.index', [
                'title' => 'Dashboard',
                'users' => User::count(),
                'items' => Item::count(),
                'categories' => Category::count(),
                'loans' => Loan::count(),

                // kondisi barang
                'goodItems' => $goodItems,
                'damagedItems' => $damagedItems,

                // status barang
                'availableItems' => $availableItems,
                'borrowedItems' => $borrowedItems,
                'repairedItems' => $repairedItems,

                // status peminjaman
                'pendingLoans' => $pendingLoans,
                'approvedLoans' => $approvedLoans,
                'rejectedLoans' => $rejectedLoans,
                'completedLoans' => $completedLoans,
            ]);
        } else {
            return view('dashboard.index', [
                'title' => 'Dashboard',
                'loans' => Loan::where('user_id', $user->id)->count(),
                'users' => 0,
                'items' => 0,
                'categories' => 0,

                'goodItems' => 0,
                'damagedItems' => 0,
                'availableItems' => 0,
                'borrowedItems' => 0,
                'repairedItems' => 0,

                'pendingLoans' => 0,
                'approvedLoans' => 0,
                'rejectedLoans' => 0,
                'completedLoans' => 0,
                ]);
        }
    }
}
