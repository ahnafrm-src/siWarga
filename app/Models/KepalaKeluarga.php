<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KepalaKeluarga extends Model
{
    //
    protected $table = "kepala_keluarga";
    protected $fillable = ['no_kk', 'nama_kepala', 'alamat', 'no_hp', 'user_id'];

    public function anggota(){
        return $this->hasMany(AnggotaKeluarga::class, 'kk_id');
    }

    public function user(){
        return $this->belongsTo(user::class, 'user_id');
        
    }
}
