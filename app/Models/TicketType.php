<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    /**
     * Kolom yang dapat diisi secara massal (Mass Assignable).
     * Nama harus SAMA PERSIS dengan kolom di database.
     */
    protected $fillable = [
        'event_id',
        'nama_tiket',
        'harga',
        'kuota',
    ];

    /**
     * Relasi: Tipe Tiket ini milik satu Event.
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Relasi: Tipe Tiket ini memiliki banyak Tiket individual.
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'ticket_type_id');
    }
}

