<?php

namespace Database\Factories;

use App\BloodBank;
use Illuminate\Database\Eloquent\Factories\Factory;

class BloodBankFactory extends Factory
{
    protected $model = BloodBank::class;

    public function definition()
    {
        return [
            // Tidak ada kolom tambahan yang perlu diisi.
        ];
    }
}