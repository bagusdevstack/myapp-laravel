<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    // Tambahkan baris ini agar kita bisa input data ke kolom 'task'
    protected $fillable = ['task'];
}
