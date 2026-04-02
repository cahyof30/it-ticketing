<?php

use Livewire\Component;

new class extends Component
{
     public $title, $description, $priority = 'low';

    public function submit()
    {
        $this->validate([
            'title' => 'required|min:3',
            'description' => 'required',
            'priority' => 'required'
        ]);

        Ticket::update([
            'user_id' => auth()->id(),
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => 'open',
            'source' => 'web'
        ]);

        session()->flash('success', 'Ticket berhasil dibuat');

        return redirect('/tickets');
    }
};
?>

<div>
    {{-- The whole future lies in uncertainty: live immediately. - Seneca --}}
</div>