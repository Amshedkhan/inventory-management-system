<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = [
        'name',
        'class',
    ];

    // Example relationship: if used with Requisition
    public function requisitions()
    {
        return $this->hasMany(Requisition::class);
    }

    // Example relationship: if used with RequestApproval
    public function requestApprovals()
    {
        return $this->hasMany(RequestApproval::class);
    }
}
