<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shelf;

class ShelfController extends Controller
{
    /**
     * Menampilkan daftar Shelf
     */
    public function index()
    {
        $shelfs = Shelf::paginate(5);
        return view('pages.admin.shelf', ['shelfs' => $shelfs]);
    }

    /**
     * Menyimpan Shelf ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shelf_name' => 'required|string|max:255',
            'shelf_position' => 'nullable|string',
        ]);

        Shelf::create($validated);

        return redirect()->route('admin.shelf')->with('success', 'Shelf created successfully!');
    }

    /**
     * Mengupdate Shelf
     */
    public function update(Request $request, $shelf_id)
{
    $validated = $request->validate([
        'shelf_name' => 'required|string|max:255',
        'shelf_position' => 'nullable|string',
    ]);

    $shelf = Shelf::find($shelf_id);

    if ($shelf) {
        $shelf->update($validated);
        return redirect()->route('admin.shelf')->with('success', 'Shelf updated successfully!');
    }

    return redirect()->route('admin.shelf')->with('error', 'Shelf not found!');
}


public function destroy($shelf_id)
{
    $shelf = Shelf::find($shelf_id);

    if ($shelf) {
        $shelf->delete();
        return redirect()->route('admin.shelf')->with('success', 'Shelf deleted successfully!');
    }

    return redirect()->route('admin.shelf')->with('error', 'Shelf not found!');
}

}