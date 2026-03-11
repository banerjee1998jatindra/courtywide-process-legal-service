<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class serve extends Model
{
    use HasFactory;

    const HAIR_COLORS = [
        'black' => 'Black',
        'brown' => 'Brown',
        'blonde' => 'Blonde',
        'gray' => 'Gray',
        'red' => 'Red',
        'auburn' => 'Auburn',
        'painted' => 'Painted',
        'salt_pepper' => 'Salt & Pepper',
        'white' => 'White',
        'bald' => 'Bald',
    ];
    const ORIGINAL = 'original';
    const COPY = 'copy';

    protected $fillable = ['mail_receipt', 'order', 'amount','attempt_type','ldmax_addr_id', 'role_type', 'order_id', 'p_t_serve', 'role', 'agent', 'phone_number', 'status', 'address', 'business_name', 'type', 'hearing_datetime','file_proof','notarize','party_id'];

    public function documents()
    {
        return $this->hasMany(document::class, 's_no')->orderBy('order', 'asc');
    }

    public function pos_documents()
    {
        return $this->hasMany(document::class, 's_no')->where('pos', true);
    }

    public function order_files()
    {
        return $this->hasMany(orderFile::class, 'servee_id');
    }
}
