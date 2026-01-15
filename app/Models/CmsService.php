<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsService extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tb_service';

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'json_params' => 'object',
        'thongtin' => 'object',
        'noibat' => 'object',
        'hanhtrinh' => 'object',
        'bosungthem' => 'object',
        'cauhoithuonggap' => 'object'

    ];

    public function getTaxonomy()
    {
        return $this->belongsTo(CmsTaxonomy::class, 'taxonomy_id', 'id');
    }
}
