<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Author;

class Author extends Component
{
    public $authors;

    public function mount()
    {
        // ambil semua data author dari database
        $this->authors = Author::all();
    }

    public function render()
    {
        return view('livewire.admin.author');
    }
}
