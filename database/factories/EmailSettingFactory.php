<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EmailSetting>
 */
class EmailSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mail_mailer' => 'smtp',
            'mail_host' => $this->faker->domainName(),
            'mail_port' => $this->faker->randomElement([465, 587, 2525]),
            'mail_username' => $this->faker->userName(),
            'mail_password' => $this->faker->password(12, 20),
            'mail_encryption' => $this->faker->randomElement(['tls', 'ssl', null]),
            'mail_from_address' => $this->faker->safeEmail(),
            'mail_from_name' => $this->faker->company(),
        ];
    }
}
