<?php

namespace App\Models;

use App\Enums\AutoReplyMatchType;
use Database\Factories\AutoReplyRuleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $device_id
 * @property string $keyword
 * @property AutoReplyMatchType $match_type
 * @property string $reply_text
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'device_id',
    'keyword',
    'match_type',
    'reply_text',
    'is_active',
])]
class AutoReplyRule extends Model
{
    /** @use HasFactory<AutoReplyRuleFactory> */
    use HasFactory;

    protected $attributes = [
        'match_type' => 'contains',
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'match_type' => AutoReplyMatchType::class,
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Device, $this>
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
