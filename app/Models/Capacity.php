<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capacity extends Model
{
    use HasFactory;
    
    public const ASSOCIATION_OR_PARTNERSHIP = 'association_or_partnership';
    public const AUTHORIZED_PERSON = 'authorized_person';
    public const BUSINESS_ORGANIZATION_FORM_UNKNOWN = 'business_organization_form_unknown';
    public const CORPORATION = 'corporation';
    public const DEFUNCT_CORPORATION = 'defunct_corporation';
    public const ESTATE = 'estate';
    public const FICTITIOUS = 'fictitious';
    public const INDIVIDUAL = 'individual';
    public const JOINT_STOCK_COMPANY_ASSOCIATION = 'joint_stock_company_association';
    public const MINOR = 'minor';
    public const OCCUPANT_PREJUDGMENT_CLAIM = 'occupant_prejudgment_claim';
    public const PUBLIC_ENTITY = 'public_entity';
    public const SOLE_PROPRIETORSHIP = 'sole_proprietorship';
    public const TRUST = 'trust';
}
