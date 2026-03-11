<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERecordingCounties extends Model
{
    use HasFactory;
    protected $table = 'e_recording_counties';
    protected $fillable = ['name','recipientID', 'state', 'link', 'document_type', 'status'];
}
