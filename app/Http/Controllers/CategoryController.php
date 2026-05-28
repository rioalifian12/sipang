<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Category::latest();

        if (!empty($search)) {
            $query->where('category_name', 'LIKE', '%' . $search . '%')
                ->orWhere('category_code', 'LIKE', '%' . $search . '%');
        }

        $categories = $query->paginate(5)->withQueryString();

        return view('dashboard.category.index', [
            'title' => 'Kategori',
            'search' => $search,
            'categories' => $categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.category.create', [
            'title' => 'Tambah Kategori',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_name' => 'required|unique:categories|min:3|max:255',
            'category_code' => 'required|unique:categories|min:3|max:3'
        ]);

        Category::create($validatedData);

        return redirect('/dashboard/categories')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('dashboard.category.edit', [
            'title' => 'Edit Kategori',
            'category' => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validatedData = $request->validate([
            'category_name' => [
                'required',
                'max:255',
                Rule::unique('categories', 'category_name')->ignore($category->id)
            ],
            'category_code' => [
                'required',
                'max:255',
                Rule::unique('categories', 'category_code')->ignore($category->id)
            ]
        ]);

        $category->update($validatedData);

        return redirect('/dashboard/categories')->with('success', 'Kategori berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->destroy($category->id);

        return redirect('/dashboard/categories')->with('success', "Kategori berhasil dihapus!");
    }
}
