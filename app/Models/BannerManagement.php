<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerManagement extends Model
{
    use HasFactory;
    protected $fillable = [
        'title','short_title','description'];
    
    static function banners()
    {
        $data=self::where('status',1)->get();
        return $data;
    }    
    
}
