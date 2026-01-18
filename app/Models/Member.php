<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;
    protected $table = 'member';
    protected $primaryKey = 'id_member';
    protected $guarded = [];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->kode_member)) {
                $model->kode_member = self::generateKodeMember();
            }
        });
    }

    public static function generateKodeMember()
    {
        $last = self::orderBy('id_member', 'desc')->first();
        $lastId = $last ? $last->id_member : 0;
        return 'M' . str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);
    }
}
