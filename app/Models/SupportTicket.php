<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'hardware' => 'Hardware',
        'software' => 'Software',
        'red'      => 'Red',
        'otros'    => 'Otros',
    ];

    public const PRIORITIES = [
        'baja'  => 'Baja',
        'media' => 'Media',
        'alta'  => 'Alta',
    ];

    public const STATUSES = [
        'pendiente'  => 'Pendiente',
        'en_proceso' => 'En proceso',
        'resuelto'   => 'Resuelto',
    ];

    // user_id y status NO son asignables en masa: los fija el controlador.
    protected $fillable = ['title', 'description', 'category', 'priority'];

    /** Una solicitud pertenece a un usuario. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pendiente'  => 'warning',
            'en_proceso' => 'info',
            'resuelto'   => 'success',
            default      => 'secondary',
        };
    }

    public function priorityColor(): string
    {
        return match ($this->priority) {
            'alta'  => 'danger',
            'media' => 'primary',
            default => 'secondary',
        };
    }
}
