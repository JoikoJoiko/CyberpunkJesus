<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PlayerServer extends Model
{
    protected $primaryKey = 'name';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['name'];

    public static function defaultName(): ?string
    {
        return DB::table('questionnaire')->where('id', 1)->value('default_server');
    }
}
