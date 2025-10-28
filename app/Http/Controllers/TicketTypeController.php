<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\TicketType;
use App\Http\Requests\StoreTicketTypeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate; // Fasad ini yang akan kita gunakan

class TicketTypeController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Event $event)
    {
        // Otorisasi: cek apakah user boleh 'create' TicketType untuk $event ini
        Gate::authorize('create', [TicketType::class, $event]);

        return view('ticket-types.create', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTicketTypeRequest $request, Event $event)
    {
        // Otorisasi: sama seperti create
        Gate::authorize('create', [TicketType::class, $event]);

        // Buat ticket type baru yang terhubung langsung dengan event
        $event->ticketTypes()->create($request->validated());

        return redirect()->route('events.edit', $event)
                        ->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event, TicketType $ticketType)
    {
        // Otorisasi: cek apakah user boleh 'update' $ticketType ini
        // $this->authorize('update', $ticketType); // <-- INI YANG LAMA
        Gate::authorize('update', $ticketType); // <-- INI YANG BARU

        return view('ticket-types.edit', compact('event', 'ticketType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTicketTypeRequest $request, Event $event, TicketType $ticketType)
    {
        // Otorisasi: sama seperti edit
        // $this->authorize('update', $ticketType); // <-- INI YANG LAMA (Baris 56 Anda)
        Gate::authorize('update', $ticketType); // <-- INI YANG BARU

        $ticketType->update($request->validated());

        return redirect()->route('events.edit', $event)
                        ->with('success', 'Tipe tiket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event, TicketType $ticketType)
    {
        // Otorisasi
        // $this->authorize('delete', $ticketType); // <-- INI YANG LAMA
        Gate::authorize('delete', $ticketType); // <-- INI YANG BARU

        // PENTING: Cek apakah sudah ada tiket yang terjual
        if ($ticketType->tickets()->exists()) {
            return redirect()->route('events.edit', $event)
                            ->with('error', 'Tidak bisa menghapus tipe tiket yang sudah memiliki pemesanan.');
        }

        $ticketType->delete();

        return redirect()->route('events.edit', $event)
                        ->with('success', 'Tipe tiket berhasil dihapus.');
    }
}
