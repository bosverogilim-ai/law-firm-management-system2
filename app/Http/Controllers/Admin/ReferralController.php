<?php

namespace App\Http\Controllers\Admin;

use App\Models\Referral;

class ReferralController extends CrudController
{
    protected string $model = Referral::class;
    protected string $route = 'referrals';
    protected string $singular = 'Referral';
    protected string $plural = 'Referrals';

    protected function columns(): array
    {
        return [
        ['field'=>'referrer_name','label'=>'Referrer'],
        ['field'=>'referred_name','label'=>'Referred Person'],
        ['field'=>'status','label'=>'Status'],
    ];
    }

    protected function fields(): array
    {
        return [
        ['name'=>'referrer_name','label'=>'Referrer name','type'=>'text','rules'=>'required|string|max:150'],
        ['name'=>'referrer_contact','label'=>'Referrer contact','type'=>'text'],
        ['name'=>'referred_name','label'=>'Referred person','type'=>'text','rules'=>'required|string|max:150'],
        ['name'=>'referred_contact','label'=>'Referred contact','type'=>'text'],
        ['name'=>'status','label'=>'Status','type'=>'select','options'=>['new'=>'New','contacted'=>'Contacted','converted'=>'Converted','lost'=>'Lost']],
        ['name'=>'notes','label'=>'Notes','type'=>'textarea'],
    ];
    }
}
