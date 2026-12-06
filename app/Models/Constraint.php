<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Constraint extends Model
{
    protected $table = 'constraints';
    protected $primaryKey = 'code_constraint';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['code_constraint', 'nama_constraint', 'deskripsi'];
}
