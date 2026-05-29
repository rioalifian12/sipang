<?php

namespace App\Http\Controllers;

use App\Exports\ItemExport;
use App\Imports\ItemImport;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Item::with('category')->latest();

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('item_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('brand', 'LIKE', '%' . $search . '%')
                    ->orWhere('item_code', 'LIKE', '%' . $search . '%')
                    ->orWhere('condition', 'LIKE', '%' . $search . '%')
                    ->orWhere('status', 'LIKE', '%' . $search . '%');

                $q->orWhereHas('category', function($categoryQuery) use ($search) {
                    $categoryQuery->where('category_name', 'LIKE', '%' . $search . '%');
                });
            });
        }

        $items = $query->paginate(10)->withQueryString();

        return view('dashboard.item.index', [
            'title' => 'Barang',
            'search' => $search,
            'items' => $items
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.item.create', [
            'title' => 'Tambah Barang',
            'unique_names' => Item::select('item_name')->distinct()->get(),
            'unique_brands' => Item::select('brand')->distinct()->get(),
            'categories' => Category::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'item_name' => 'required|max:255',
            'brand' => 'required|max:255',
            'image' => 'nullable|image|max:3072',
        ]);

        $category = Category::findOrFail($request->category_id);

        $prefixCategory = $category->category_code;

        $year = date('Y');

        $prefixComplete = $prefixCategory . "-" . $year . "-";

        do {
            $randomNumber = rand(1, 99999);

            $formattedRandom = str_pad($randomNumber, 5, '0', STR_PAD_LEFT);

            $newItemCode = $prefixComplete . $formattedRandom;

        } while (Item::where('item_code', $newItemCode)->exists());

        if ($request->file('image')) {
            $validatedData['image'] = $request->file('image')->store('item_images', 'public');
        }

        Item::create([
            'category_id' => $validatedData['category_id'],
            'item_name' => $validatedData['item_name'],
            'brand' => $validatedData['brand'],
            'item_code' => $newItemCode,
            'image' => $validatedData['image'] ?? null,
        ]);

        return redirect('/dashboard/items')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return view('dashboard.item.show',[
            'title' => 'Detail Barang',
            'item' => $item
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        return view('dashboard.item.edit', [
            'title' => 'Edit Barang',
            'item' => $item,
            'categories' => Category::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'item_name' => 'required|max:255',
            'brand' => 'required|max:255',
            'condition' => 'required|in:bagus,rusak',
            'status' => 'required|in:tersedia,dipinjam,diperbaiki',
            'image' => 'nullable|image|file|max:3072',
        ]);

        if($request->file('image')) {
            if ($request->oldImage) {
                Storage::disk('public')->delete($request->oldImage);
            }
            $validatedData['image'] = $request->file('image')->store('item_images', 'public');
        }

        $item->update($validatedData);

        return redirect('/dashboard/items')->with('success', 'Barang berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        if($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->destroy($item->id);

        return redirect('/dashboard/items')->with('success', 'Barang berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new ItemExport, 'items-' . now()->format('Ymd') . '.xlsx');
    }

    public function import(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|mimes:xlsx,xls,csv|max:3072'
            ]);

            Excel::import(new ItemImport, $request->file('file'));

            return redirect('/dashboard/items')->with('success', 'Barang berhasil di import!');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'file' => 'Data yang dikirim tidak sesuai!'
            ]);
        }
    }

    public function printQrCode()
    {
        return view('dashboard.item.index', [
            'title' => 'Data Barang',
            'items' => Item::latest()->paginate(10)
        ]);
    }

    public function printAllTags()
    {
        return view('dashboard.item.print_tag', [
            'title' => 'Cetak Massal Asset Tag',
            'items' => Item::all()
        ]);
    }

    public function printSingleTag(Item $item)
    {
        return view('dashboard.item.single_print_tag', [
            'title' => 'Cetak Single Asset Tag',
            'item' => $item
        ]);
    }
}
