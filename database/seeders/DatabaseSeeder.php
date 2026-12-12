<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\User;
use App\Department;
use App\Appointment;
use App\Bed;
use App\BedAllotment;
use App\CaseHistory;
use App\DayoffSchedule;
use App\Document;
use App\Expense;
use App\Finance;
use App\LapReport;
use App\LapTemplate;
use App\Medicine;
use App\MedicineCategory;
use App\Payment;
use App\PaymentItem;
use App\Prescription;
use App\TimeSchedule;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Data utama
        Department::factory()->count(10)->create();

        // 2. Membuat User berdasarkan jenisnya
        User::factory()->count(5)->state(['type' => 'admin'])->create();
        User::factory()->count(10)->state(['type' => 'doctor'])->create();
        User::factory()->count(20)->state(['type' => 'patient'])->create();
        User::factory()->count(5)->state(['type' => 'nurse'])->create();
        User::factory()->count(3)->state(['type' => 'accountant'])->create();
        User::factory()->count(3)->state(['type' => 'pharmacist'])->create();
        User::factory()->count(2)->state(['type' => 'laboratorist'])->create();
        User::factory()->count(2)->state(['type' => 'receptionist'])->create();

        // 3. Relasi User dengan Department
        $departments = Department::all();

        User::all()->each(function ($user) use ($departments) {
            $user->departments()->attach($departments->random()->id);
        });

        // 4. Data pendukung
        LapTemplate::factory()->count(10)->create();
        MedicineCategory::factory()->count(10)->create();
        PaymentItem::factory()->count(10)->create();

        // 5. Data yang bergantung pada data pendukung
        Bed::factory()->count(10)->create();
        Medicine::factory()->count(10)->create();

        // 6. Data transaksi dan operasional
        Finance::factory()->count(1)->create();
        Expense::factory()->count(10)->create();

        Appointment::factory()->count(10)->create();
        BedAllotment::factory()->count(10)->create();
        CaseHistory::factory()->count(10)->create();
        DayoffSchedule::factory()->count(10)->create();
        Document::factory()->count(10)->create();
        LapReport::factory()->count(10)->create();
        TimeSchedule::factory()->count(10)->create();

        // 7. Pembayaran beserta detail item
        Payment::factory()->count(10)->create()->each(function ($payment) {
            $payment->paymentItems()->attach(
                PaymentItem::all()->random(3),
                ['payment_item_quantity' => 50]
            );
        });

        // 8. Resep beserta obat
        Prescription::factory()->count(10)->create()->each(function ($prescription) {
            $prescription->medicines()->attach(
                Medicine::all()->random(3),
                ['instructions' => 'test']
            );
        });
    }
}