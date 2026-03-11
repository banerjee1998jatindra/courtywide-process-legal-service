<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERecord extends Model
{
    use HasFactory;

    const STATUS_RECORDED = 'RECORDED';
    const STATUS_REJECTED = 'REJECTED';

    protected $fillable = ['submission_fee','order_id', 'doc_id', 'doc_file', 'recorded_document', 'status', 'reason', 'doc_name', 'case_participant'];

    public function documents()
    {
        return $this->hasMany(DocumentRecords::class);
    }
}
