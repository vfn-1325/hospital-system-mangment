<?php

namespace Database\Factories;

use App\Donor;
use Illuminate\Database\Eloquent\Factories\Factory;

class DonorFactory extends Factory
{
    protected $model = Donor::class;

    public function definition()
    {
        return [
            // Tidak ada kolom tambahan yang perlu diisi.
        ];
    }
}