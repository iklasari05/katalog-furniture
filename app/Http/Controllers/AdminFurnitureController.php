<?php

namespace App\Http\Controllers;

use App\Models\Furniture;
use Illuminate\Http\Request;

class AdminFurnitureController extends Controller
{
    public function index()
    {
        $furnitures = Furniture::all();

        return view('admin.furniture.index', compact('furnitures'));
    }

    public function create()
    {
        return view('admin.furniture.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'category' => 'required',
        'material' => 'required',
        'price' => 'required|numeric',
        'dimensions' => 'required',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imageName = time().'.'.$request->image->extension();

    $request->image->move(public_path('assets/images'), $imageName);

    Furniture::create([
        'name' => $request->name,
        'category' => $request->category,
        'material' => $request->material,
        'price' => $request->price,
        'dimensions' => $request->dimensions,
        'image' => $imageName,
    ]);

    return redirect()->route('furniture.index')
                     ->with('success', 'Data berhasil ditambahkan');
}

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
{
    $furniture = Furniture::findOrFail($id);

    return view('admin.furniture.edit', compact('furniture'));
}

    public function update(Request $request, string $id)
{
    $request->validate([
        'name' => 'required',
        'category' => 'required',
        'material' => 'required',
        'price' => 'required|numeric',
        'dimensions' => 'required',
    ]);

    $furniture = Furniture::findOrFail($id);

    if ($request->hasFile('image')) {

        $imageName = time().'.'.$request->image->extension();

        $request->image->move(public_path('assets/images'), $imageName);

        $furniture->image = $imageName;
    }

    $furniture->name = $request->name;
    $furniture->category = $request->category;
    $furniture->material = $request->material;
    $furniture->price = $request->price;
    $furniture->dimensions = $request->dimensions;

    $furniture->save();

    return redirect()->route('furniture.index')
                     ->with('success', 'Data berhasil diperbarui.');
}
    public function destroy(string $id)
{
    $furniture = Furniture::findOrFail($id);

    // Hapus gambar jika ada
    $imagePath = public_path('assets/images/' . $furniture->image);

    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Hapus data dari database
    $furniture->delete();

    return redirect()->route('furniture.index')
                     ->with('success', 'Data furniture berhasil dihapus.');
}
}