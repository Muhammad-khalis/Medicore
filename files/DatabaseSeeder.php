<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@medicore.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Doctors
        $doctors = [
            ['name'=>'Dr. Sarah Ahmed',   'email'=>'sarah@medicore.com',   'phone'=>'0300-1234567', 'specialization'=>'Cardiology',      'qualification'=>'MBBS, FCPS', 'experience_years'=>12],
            ['name'=>'Dr. Bilal Khan',    'email'=>'bilal@medicore.com',   'phone'=>'0301-2345678', 'specialization'=>'Orthopedics',     'qualification'=>'MBBS, MRCS', 'experience_years'=>8],
            ['name'=>'Dr. Ayesha Malik',  'email'=>'ayesha@medicore.com',  'phone'=>'0302-3456789', 'specialization'=>'Pediatrics',      'qualification'=>'MBBS, DCH',  'experience_years'=>6],
            ['name'=>'Dr. Omar Farooq',   'email'=>'omar@medicore.com',    'phone'=>'0303-4567890', 'specialization'=>'Neurology',       'qualification'=>'MBBS, FCPS', 'experience_years'=>15],
            ['name'=>'Dr. Zara Hussain',  'email'=>'zara@medicore.com',    'phone'=>'0304-5678901', 'specialization'=>'Dermatology',     'qualification'=>'MBBS, DDVL', 'experience_years'=>5],
        ];

        foreach ($doctors as $d) {
            Doctor::create(array_merge($d, ['status' => 'active']));
        }

        // Patients
        $patients = [
            ['name'=>'Muhammad Ali',    'email'=>'mali@email.com',    'phone'=>'0311-1111111', 'date_of_birth'=>'1985-03-15', 'gender'=>'male',   'blood_group'=>'A+',  'address'=>'House 5, Street 3, Rawalpindi'],
            ['name'=>'Fatima Zahra',    'email'=>'fatima@email.com',  'phone'=>'0312-2222222', 'date_of_birth'=>'1992-07-22', 'gender'=>'female', 'blood_group'=>'B+',  'address'=>'Block C, F-7, Islamabad'],
            ['name'=>'Ahmed Hassan',    'email'=>'ahmed@email.com',   'phone'=>'0313-3333333', 'date_of_birth'=>'1978-11-08', 'gender'=>'male',   'blood_group'=>'O+',  'address'=>'Gulberg III, Lahore'],
            ['name'=>'Sana Iqbal',      'email'=>'sana@email.com',    'phone'=>'0314-4444444', 'date_of_birth'=>'2000-01-30', 'gender'=>'female', 'blood_group'=>'AB+', 'address'=>'Saddar, Karachi'],
            ['name'=>'Usman Tariq',     'email'=>'usman@email.com',   'phone'=>'0315-5555555', 'date_of_birth'=>'1965-09-12', 'gender'=>'male',   'blood_group'=>'A-',  'address'=>'Cantt, Peshawar', 'allergies'=>'Penicillin'],
            ['name'=>'Hira Baig',       'email'=>'hira@email.com',    'phone'=>'0316-6666666', 'date_of_birth'=>'1990-05-17', 'gender'=>'female', 'blood_group'=>'B-',  'address'=>'Model Town, Lahore'],
            ['name'=>'Kamran Sheikh',   'email'=>'kamran@email.com',  'phone'=>'0317-7777777', 'date_of_birth'=>'1955-12-03', 'gender'=>'male',   'blood_group'=>'O-',  'address'=>'DHA, Karachi', 'medical_history'=>'Hypertension, Diabetes Type 2'],
            ['name'=>'Nimra Asif',      'email'=>'nimra@email.com',   'phone'=>'0318-8888888', 'date_of_birth'=>'2010-04-25', 'gender'=>'female', 'blood_group'=>'A+',  'address'=>'I-8, Islamabad'],
        ];

        foreach ($patients as $p) {
            Patient::create($p);
        }

        // Appointments
        $statuses    = ['pending', 'pending', 'completed', 'completed', 'confirmed', 'cancelled'];
        $reasons     = ['Chest pain and shortness of breath', 'Knee pain after injury', 'Fever and cough in child', 'Severe headaches', 'Skin rash and itching', 'Regular checkup', 'Blood pressure monitoring', 'Follow-up visit'];

        for ($i = 0; $i < 20; $i++) {
            Appointment::create([
                'patient_id'       => rand(1, 8),
                'doctor_id'        => rand(1, 5),
                'appointment_date' => now()->addDays(rand(-10, 10))->setHour(rand(9, 17))->setMinute(0),
                'reason'           => $reasons[array_rand($reasons)],
                'status'           => $statuses[array_rand($statuses)],
            ]);
        }

        $this->command->info('✅ Seeded: 1 admin, 5 doctors, 8 patients, 20 appointments');
        $this->command->info('   Login: admin@medicore.com / password');
    }
}
