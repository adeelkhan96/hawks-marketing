<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'subject', 'message', 'is_spam', 'spam_reason'];

    protected $casts = [
        'read_at' => 'datetime',
        'is_spam' => 'boolean',
    ];

    /** Messages that passed the spam filter (or were marked "not spam" by an admin). */
    public function scopeInbox($query)
    {
        return $query->where('is_spam', false);
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
