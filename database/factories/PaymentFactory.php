<?php

namespace Database\Factories;

use App\Payment;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition()
    {
        $subTotal = $this->faker->numberBetween(10000, 500000);
        $taxes = $this->faker->numberBetween(0, 50000);
        $total = $subTotal + $taxes;

        $amountReceived = $this->faker->numberBetween($total, $total + 100000);
        $amountToPay = $amountReceived - $total;

        $doctorCommission = $this->faker->numberBetween(
            0,
            (int) ($total * 0.3)
        );

        return [
            'patient_id' => User::where('type', 'patient')
                ->inRandomOrder()
                ->value('id'),
            'doctor_id' => User::where('type', 'doctor')
                ->inRandomOrder()
                ->value('id'),
            'sub_total' => $subTotal,
            'taxes' => $taxes,
            'total' => $total,
            'amount_received' => $amountReceived,
            'amount_to_pay' => $amountToPay,
            'doctor_commission' => $doctorCommission,
        ];
    }
}