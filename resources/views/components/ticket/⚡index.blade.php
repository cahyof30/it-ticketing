<?php

use Livewire\Component;
use App\Models\Ticket;
use App\Models\TicketStatus;

new class extends Component
{
    public $status = '';

    public function getStatusesProperty()
    {
        return TicketStatus::all();
    }

    public function getTicketsProperty()
    {
        $query = Ticket::with(['status', 'priority']);

        if (!Auth::user()->hasAnyRole(['admin', 'it_support'])) {
            $query->where('user_id', auth()->id());
        }

        if ($this->status) {
            $query->where('status_id', $this->status);
        }

        return $query->latest()->get();
        
        // return Ticket::all();
    }
};
?>

@extends('components.dashboard')
@section('content')
 <div class="card w-100">
              <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-4">Recent Tickets</h5>
                <div class="table-responsive">
                  <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4">
                      <tr>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Id</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Pelapor</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Judul</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Prioritas</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Opsi</h6>
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      @php
                        $i = 1;
                      @endphp
                     @foreach ($this->tickets as $t)
                        <tr>
                        <td class="border-bottom-0"><h6 class="fw-semibold mb-0">{{ $i++ }}</h6></td>
                        <td class="border-bottom-0">
                            <h6 class="fw-semibold mb-1">{{ $t->user->name }}</h6>
                            <span class="fw-normal">Dept. {{ $t->user->division->div_name ?? 'N/A' }}</span>
                        </td>
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal">{{ $t->title }}</p>
                        </td>
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary rounded-3 fw-semibold">{{ $t->priority->name }}</span>
                          </div>
                        </td>
                        <td class="border-bottom-0">
                          <button type="button" class="btn btn-sm btn-outline-primary m-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M5 21h14c1.1 0 2-.9 2-2v-8h-2v8H5V5h8V3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2"/><path fill="currentColor" d="M7 14v2c0 .55.45 1 1 1h2c.27 0 .52-.11.71-.29l7.65-7.65l-3.41-3.41L7.3 13.3a1 1 0 0 0-.29.71Zm13.71-7.29a.996.996 0 0 0 0-1.41l-2-2a.996.996 0 0 0-1.41 0l-1.65 1.65l3.41 3.41z"/></svg></button>
                          <button type="button" class="btn btn-sm btn-outline-danger m-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16m-10 4v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg></button>
                        </td>
                      </tr>   
                     @endforeach                
                    </tbody>
                  </table>
                </div>
              </div>
    </div>
    @endsection