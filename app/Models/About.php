<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;
    protected $fillable = [
        'title','description'];
    
    static function abouts()
    {
        $data=self::where('status',1)->get();
        return $data;
    }    
    
}
