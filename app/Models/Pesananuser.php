<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pesananuser extends Model
{
    use HasFactory;
      protected $table = 'pesanan';
      protected $fillable = [
        'user_id','travel_id', 'harga', 'jumlahtiket','total' , 'penjumputan', 'tanggal','jam'
    ];
    public $timestamps = true;
     /**
     * Get the user that owns the Pemesananlogs
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the travel that owns the Pemesananlogs
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function travel(): BelongsTo
    {
        return $this->belongsTo(Travel::class);
    }
}
