<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pemesananlogs extends Model
{
    use HasFactory;
    protected $table = 'pemesanan';

    protected $fillable = [
        'user_id', 'travel_id', 'tanggal_pemesanan', 'return_date'
    ];

    /**
     * Get the user that owns the Pemesananlogs
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the travel that owns the Pemesananlogs
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function travel(): BelongsTo
    {
        return $this->belongsTo(Travel::class, 'travel_id', 'id');
    }
}
