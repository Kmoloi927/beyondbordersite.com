<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailAuditLog extends Model
{
    protected $table = 'bb_email_audit_logs';

    public $timestamps = false;

    protected $fillable = [
        'idempotency_key',
        'event_type',
        'mailable',
        'user_id',
        'booking_ref',
        'olympus_event_id',
        'olympus_tx_ref',
        'from_email',
        'to_email',
        'bcc_emails',
        'reply_to',
        'subject',
        'status',
        'error_message',
        'sent_at',
        'created_at',
    ];

    protected $casts = [
        'bcc_emails' => 'array',
        'sent_at' => 'datetime',
        'created_at' => 'datetime',
    ];
}
