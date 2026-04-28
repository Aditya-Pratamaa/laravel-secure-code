<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model XssLabComment
 * 
 * Model khusus untuk Lab XSS (tabel: xss_lab_comments)
 * TERPISAH dari Comment model untuk ticket biasa
 * 
 * ⚠️ PERINGATAN: Model ini digunakan untuk demonstrasi keamanan!
 * Tabel ini menyimpan data yang mungkin mengandung XSS
 */
class XssLabComment extends Model
{
    use HasFactory;

    protected $table = 'xss_lab_comments';

    protected $fillable = [
        'ticket_id',
        'author_name',
        'content',
    ];

    /**
     * Relasi: XssLabComment belongs to Ticket
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}
