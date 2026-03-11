<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProofType extends Model
{
    use HasFactory;

    const TYPE_SUBPOENA = 'subpoena';
    const TYPE_SERVING = 'serving';
    const NOTICE_3_30_DAY = '3_30_day_notice';
    const CA_SUMMONS_POS_010 = 'ca_summons_pos_010';
    const SUBPOENA = 'subpoena';
    const SMALL_CLAIMS = 'small_claims';
    const LEVY_EWO = 'levy_ewo';
    const OPPOSING_PARTY_1011 = 'opposing_party_1011';
    const COURT_NOTICE = 'court_notice';
    const CA_FAMILY_SUMMONS = 'ca_family_summons';
    const FEDERAL = 'federal';
    const NOTARY = 'notary';
    const SUBPOENA_DOMESTICATION = 'subpoena_domestication';
}
