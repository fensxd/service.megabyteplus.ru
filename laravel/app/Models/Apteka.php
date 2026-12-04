<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Apteka extends Model
{
  protected $fillable = ['uid', 'name', 'address', 'is_active', 'is_force_hidden', 'override_reason'];

  public function scopePubliclyVisible(Builder $query): Builder
  {
    return $query
      ->where('is_active', true)
      ->where('is_force_hidden', false);
  }
}
