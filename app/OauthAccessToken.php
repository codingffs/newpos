<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OauthAccessToken extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';
}
