<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    /**
     * 📄 Menampilkan daftar Author dengan pagination
     */
    public function index()
    {
        $authors = Author::paginate(2);
        return view('pages.admin.author', ['authors' => $authors]);
    }

    /**
     * ➕ Menyimpan Author baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'author_description' => 'nullable|string',
        ]);

        Author::create($validated);

        return redirect()->route('admin.author')->with('success', 'Author created successfully!');
    }

    /**
     * ✏ Mengupdate Author menggunakan Custom Method dari Model
     */
    public function update(Request $request, $author_id)
{
    $validated = $request->validate([
        'author_name' => 'required|string|max:255',
        'author_description' => 'nullable|string',
    ]);

    $author = Author::find($author_id);

    if ($author) {
        $author->update($validated); // bawaan Eloquent
        return redirect()->route('admin.author')->with('success', 'Author updated successfully!');
    }

    return redirect()->route('admin.author')->with('error', 'Author not found!');
}


public function destroy($author_id)
{
    $author = Author::find($author_id);

    if ($author) {
        $author->delete(); // bawaan Eloquent
        return redirect()->route('admin.author')->with('success', 'Author deleted successfully!');
    }

    return redirect()->route('admin.author')->with('error', 'Author not found!');
}

}