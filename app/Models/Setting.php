<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'system_name',
        'orginization_name',
        'timezone_id',
        'date_format_id',
        'language_id',
        'email_notify',
        'push_notify',
        'request_approval_alert',
        'stock_alert',
        'system_update',
        'session_timeout',
        'password_expiry',
        'max_login_attempts',
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'use_ssl_tls'
    ];

    public function timezone()
    {
        return $this->belongsTo(Timezone::class);
    }
    public function dateFormat()
    {
        return $this->belongsTo(DateFormat::class);
    }
    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}
