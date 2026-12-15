<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentSequence extends Model
{
    protected $table = 'document_sequences';

    protected $fillable = ['tenant_id', 'branch_id', 'doc_type', 'period', 'prefix', 'last_number', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return [
            'last_number' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
