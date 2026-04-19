<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    protected $table = 'vendor_profile';
    public    $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'LIFNR';

    // allow mass assignment of all SAP fields
    protected $fillable = [
        'LIFNR','NAME1','NAME2','ADRNR','STENR',
        'STREET','HOUSE_NUM1','CITY1',
        'COUNTRY','REGION','TEL_NUMBER','EMAIL','STCEG'
    ];
}
