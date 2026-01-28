<?php

namespace App\Livewire\Backend\Genre;

use App\Models\Genre;
use Livewire\Component;
use Illuminate\Support\Str;

class Index extends Component
{
    public $name, $slug, $uuid;
    public $showForm = false;
    public function render()
    {
        $genre = Genre::latest()->get();
        return view('livewire.backend.genre.index', compact('genre'));
    }

    public function create()
    {
        $this->reset();
        $this->showForm = true;
    }

    public function edit(string $uuid)
    {
        $genre = Genre::where('uuid', $uuid)->firstOrFail();
        $this->uuid = $genre->uuid;
        $this->name = $genre->name;
        $this->slug = $genre->slug;
        $this->showForm = true;
    }

    public function backToTable()
    {
        $this->showForm = false;
    }

    public function save($uuid = null)
    {
        $uuid = $this->uuid;
        $this->validate([
            'name' => 'required|string|max:255|unique:genres,name,' . $uuid . ',uuid',
            'slug' => 'required|string|max:255|unique:genres,slug,' . $uuid . ',uuid'
        ]);

        Genre::updateOrCreate(
            [
                'uuid' => $uuid
            ],
            [
                'name' => $this->name,
                'slug' => $this->slug,
            ]);

        session()->flash('message', 'Genre created successfully.');
        $this->reset();
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function delete(string $uuid)
    {
        $genre = Genre::where('uuid', $uuid)->firstOrFail();
        $genre->delete();
        
        session()->flash('success', 'Genre deleted successfully.');
    }
}
