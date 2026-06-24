<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'date_of_birth', 'gender',
        'blood_group', 'address', 'emergency_contact',
        'allergies', 'medical_history',
    ];

    protected $appends = ['age'];

    public function getAgeAttribute(): int
    {
        return \Carbon\Carbon::parse($this->date_of_birth)->age;
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }
}