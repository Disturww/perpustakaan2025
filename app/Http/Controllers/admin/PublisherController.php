<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Publisher;

class PublisherController extends Controller
{

    public function index()
    {
        $publishers = Publisher::paginate(2);
        return view('pages.admin.publisher', ['publishers' => $publishers]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'publisher_name' => 'required|string|max:255',
            'publisher_description' => 'nullable|string',
        ]);

        Publisher::create($validated);

        return redirect()->route('admin.publisher')->with('success', 'Publisher created successfully!');
    }


    public function update(Request $request, $publisher_id)
{
    $validated = $request->validate([
        'publisher_name' => 'required|string|max:255',
        'publisher_description' => 'nullable|string',
    ]);

    $publisher = Publisher::find($publisher_id);

    if ($publisher) {
        $publisher->update($validated); // bawaan Eloquent
        return redirect()->route('admin.publisher')->with('success', 'Publisher updated successfully!');
    }

    return redirect()->route('admin.publisher')->with('error', 'Publisher not found!');
}


public function destroy($publisher_id)
{
    $publisher = Publisher::find($publisher_id);

    if ($publisher) {
        $publisher->delete(); // bawaan Eloquent
        return redirect()->route('admin.publisher')->with('success', 'Publisher deleted successfully!');
    }

    return redirect()->route('admin.publisher')->with('error', 'Publisher not found!');
}

}