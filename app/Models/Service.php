<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'title','short_title','description','detail'];
    
    static function services()
    {
        $data=self::where('status',1)->get();
        return $data;
    }    
    
}
