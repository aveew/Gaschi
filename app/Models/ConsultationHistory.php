<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationHistory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_name',
        'user_nim',
        'facts_input',
        'recommendation_id',
        'final_cf',
        'reasoning_trace',
        'expert_validation',
        'expert_notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'facts_input' => 'array',
            'final_cf' => 'float',
            'reasoning_trace' => 'array',
        ];
    }

    /**
     * Get the inferred recommendation for this consultation, if any.
     */
    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class);
    }
}
