<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['osm_id', 'name', 'category', 'type', 'address', 'lat', 'lng', 'time'])]
class Locations extends Model {}
