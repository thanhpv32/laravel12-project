<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    
    protected $table = 'tb_voucher';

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
    protected $casts = [];
    
    
    public static function getVoucher($code,$date_at)
    {
        $query = Voucher::select('tb_voucher.*')
        ->where('code','=',$code)
        ->where('status','=',1)
        ->whereRaw('start_date is null or DATE_FORMAT(start_date,"%Y%m%d%H%i%s") <='.date('YmdHis',strtotime($date_at)))
        ->whereRaw('end_date is null or DATE_FORMAT(end_date,"%Y%m%d%H%i%s") >='.date('YmdHis',strtotime($date_at)))
        ->first();
        
        return $query;
    }

    public static function getVoucherId($id,$date_at)
    {
        $query = Voucher::select('tb_voucher.*')
        ->where('id','=',$id)
        ->where('status','=',1)
        ->whereRaw('start_date is null or DATE_FORMAT(start_date,"%Y%m%d%H%i%s") <='.date('YmdHis',strtotime($date_at)))
        ->whereRaw('end_date is null or DATE_FORMAT(end_date,"%Y%m%d%H%i%s") >='.date('YmdHis',strtotime($date_at)))
        ->first();
        
        return $query;
    }

}
