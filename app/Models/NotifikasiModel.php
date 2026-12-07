<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotifikasiModel extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = [
        'jenis',
        'kategori',
        'status',
        'pesan',
        'updated_by',
        'reset_request_id',
    ];

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(UserModel::class, 'updated_by', 'id_user');
    }

    public function getUpdatedByUserAttribute(): ?string
    {
        return $this->getRelationValue('updatedByUser')?->username;
    }
}
