<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded('id')]
class WarningLetter extends Model
{
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
