<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessServingForm extends Model
{
    use HasFactory;
    protected $fillable = ['form_name', 'file_path', 'proof_type_id', 'parent_id', 'execution_type', 'capacity', 'x_axis','y_axis', 'x_axis_page_2', 'y_axis_page_2', 'signature_height', 'signature_width', 'photo_attachment_x_axis', 'photo_attachment_y_axis', 'photo_attachment_height', 'photo_attachment_width', 'photo_attachment', 'mail_receipt', 'main', 'mailing', 'certified_mailing', 'status','mail_receipt'];

    public function posInformations()
    {
        return $this->hasMany(PosInformation::class, 'pos_form_id', 'id');
    }
}
