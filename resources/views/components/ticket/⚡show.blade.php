<?php

use Livewire\Component;
use App\Models\Ticket;
use App\Models\User;

new class extends Component
{
    public $ticket;
    public $status;
    public $assigned_to;

    public function mount($id)
    {
        $this->ticket = Ticket::findOrFail($id);
        $this->status = $this->ticket->status;
        $this->assigned_to = $this->ticket->assigned_to;
    }

    public function update()
    {
        if (!auth()->user()->can('ticket.update')) {
            abort(403);
        }

        $this->ticket->update([
            'status' => $this->status,
            'assigned_to' => $this->assigned_to
        ]);

        session()->flash('success', 'Updated');
    }

    public function getUsersProperty()
    {
        return User::role('it_support')->get();
    }
};
?>

<div>
    <h1 class="text-xl font-bold mb-4">Ticket Detail</h1>

    <p><strong>{{ $ticket->title }}</strong></p>
    <p>{{ $ticket->description }}</p>

    @can('ticket.update')
    <div class="mt-4">
        <select wire:model="status" class="border p-2 w-full mb-2">
            <option value="open">Open</option>
            <option value="progress">Progress</option>
            <option value="closed">Closed</option>
        </select>

        <select wire:model="assigned_to" class="border p-2 w-full mb-2">
            <option value="">-- assign --</option>
            @foreach($this->users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <button wire:click="update" class="bg-green-500 text-white px-4 py-2">
            Update
        </button>
    </div>
    @endcan
</div>