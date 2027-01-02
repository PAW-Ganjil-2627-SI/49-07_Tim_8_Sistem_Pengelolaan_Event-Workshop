<?php

namespace App\Models;

use App\Models\Scopes\EventOwnerScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'events';

    protected $fillable = [
        'user_id', 'event_code', 'title', 'category', 'description',
        'session_duration', 'total_sessions', 'status',
    ];

    protected $casts = [
        'session_duration' => 'integer',
        'total_sessions' => 'integer',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new EventOwnerScope);

        // Event baru otomatis menjadi milik user yang sedang login
        static::creating(function (Event $event) {
            $event->user_id ??= Auth::id();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function syllabuses()
    {
        return $this->hasMany(EventSyllabus::class, 'event_id');
    }

    public function ticketTiers()
    {
        return $this->hasMany(TicketTier::class, 'event_id');
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class, 'event_id');
    }

    public function eventSpeakers()
    {
        return $this->hasMany(EventSpeaker::class, 'event_id');
    }

    public function mainSpeaker()
    {
        return $this->belongsTo(Speaker::class, 'main_speaker_id');
    }

    public function speakers()
    {
        return $this->belongsToMany(Speaker::class, 'event_speakers', 'event_id', 'speaker_id')
            ->withPivot(['syllabus_id', 'role_topic'])
            ->withTimestamps();
    }
}
