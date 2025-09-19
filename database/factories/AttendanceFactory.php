<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        $status = $this->faker->randomElement(['Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alpha']);

        return [
            'user_id' => User::factory(),
            'date' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'status' => $status,
            'check_in' => $status === 'Hadir' 
            ? Carbon::createFromTime(rand(7, 8), rand(0, 59), 0)->format('H:i:s') 
            : null,
            'check_out' => $status === 'Hadir' 
            ? Carbon::createFromTime(rand(16, 17), rand(0, 59), 0)->format('H:i:s') 
            : null,
        ];
    }
}
