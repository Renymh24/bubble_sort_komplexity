<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SortData extends Model
{
    // Disable timestamps for this model karena tidak menggunakan database
    public $timestamps = false;
    protected $guarded = [];
    public $table = null; // Tidak terhubung ke tabel database manapun
    public $incrementing = false;

    public $original_data;
    public $sorted_data;
    public $comparisons;
    public $swaps;
    public $time_complexity;

}