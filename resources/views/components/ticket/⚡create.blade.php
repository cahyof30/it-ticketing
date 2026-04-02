<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
 use WithFileUploads;

    public $title, $description, $category_id, $attachment;

    public function getCategoriesProperty()
    {
        return TicketCategory::all();
    }

    public function submit()
{
    $this->validate([
        'title' => 'required|min:3',
        'description' => 'required',
        'category_id' => 'required'
    ]);

    try {
        // Ambil kategori
        $category = TicketCategory::findOrFail($this->category_id);


    $filePath = null;

    if ($this->attachment) {
        $filePath = $this->attachment->store('tickets', 'public');
    }

        // Simpan data
        Ticket::create([
            'ticket_code' => 'TCK-' . now()->format('YmdHis'),
            'user_id' => auth()->id(),
            'department_id' => auth()->user()->department_id ?? 1,
            'category_id' => $this->category_id, // 🔥 WAJIB
            'priority_id' => $category->priority_id,
            'status_id' => 1,
            'assigned_to' => null,
            'title' => $this->title,
            'description' => $this->description,
        ]);

        session()->flash('success', 'Ticket berhasil dibuat');

        return redirect('/tickets');

    } catch (\Exception $e) {
        dd($e->getMessage()); // 🔥 tampilkan error asli
    }
}
};
?>

@extends('components.dashboard')
@section('content')

<h1 class="text-xl font-bold mb-4">Create Ticket</h1>

@if(session()->has('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Buat Tiket</h5>

       <form wire:submit.prevent="submit" enctype="multipart/form-data">

    {{-- TITLE --}}
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" class="form-control" wire:model="title">
        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- KATEGORI --}}
    <div class="mb-3">
        <label class="form-label">Kategori</label>
       <select class="form-control" wire:model="category_id">
    <option value="">-- Pilih Kategori --</option>
    @foreach ($this->categories as $category)
        <option value="{{ $category->id }}">
            {{ $category->name }}
        </option>
    @endforeach
</select>
         @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
    <label class="form-label">Deskripsi</label>

    <textarea 
        class="form-control" 
        wire:model="description"
        rows="4"
    ></textarea>

    @error('description') 
        <small class="text-danger">{{ $message }}</small> 
    @enderror
</div>

    {{-- FILE UPLOAD --}}
    <div class="mb-3">
        <label class="form-label">Upload File</label>
        <input type="file" class="form-control" wire:model="attachment">

        @error('attachment') 
            <small class="text-danger">{{ $message }}</small> 
        @enderror

        {{-- Loading indicator --}}
        <div wire:loading wire:target="attachment" class="text-info mt-1">
            Uploading...
        </div>
    </div>

    {{-- CHECKBOX --}}
    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" wire:model="agree">
        <label class="form-check-label">Check me out</label>
    </div>

    <button type="submit" class="btn btn-primary">
        Submit
    </button>

</form>
    </div>
</div>

@endsection