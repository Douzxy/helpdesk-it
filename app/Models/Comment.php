<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Comment extends Model
{
    use LogsActivity;
    use SoftDeletes;

    protected $fillable = [
        'tiket_id',
        'user_id',
        'comment',
        'attachments',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                '*',
                'ticket.title',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'tiket_id');
    }

    /**
     * Format comment text for public & admin views:
     * - Strips all emojis and unicode symbols completely
     * - Converts **text** to <strong>text</strong> (bold)
     * - Converts *text* to <strong>text</strong> (bold)
     * - Preserves HTML formatting and handles newlines
     */
    public function getFormattedCommentAttribute(): string
    {
        $regex = '/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{1F700}-\x{1F77F}\x{1F780}-\x{1F7FF}\x{1F800}-\x{1F8FF}\x{1F900}-\x{1F9FF}\x{1FA00}-\x{1FA6F}\x{1FA70}-\x{1FAFF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}\x{2300}-\x{23FF}\x{2B50}\x{200D}\x{FE0F}\x{FE0E}]/u';
        $text = preg_replace($regex, '', $this->comment ?? '');
        $text = preg_replace('/\*\*(.+?)\*\*/s', '<strong class="font-bold text-slate-800">$1</strong>', $text);
        $text = preg_replace('/\*([^\*]+)\*/s', '<strong class="font-bold text-slate-800">$1</strong>', $text);
        if (! str_contains($text, '<br')) {
            $text = nl2br($text);
        }
        return trim($text);
    }
}
