<?php

namespace Database\Factories;

use App\Enums\TicketPriority;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'created_by' => User::whereHas('roles', fn ($query) => $query->where('name', 'client'))
                ->inRandomOrder()->value('id'),
            'assigned_by' => User::whereHas('roles', fn ($query) => $query->where('name', 'administrator'))
                ->inRandomOrder()->value('id'),
            'assigned_to' => User::whereHas('roles', fn ($query) => $query->where('name', 'agent'))
                ->inRandomOrder()->value('id'),
            'subject' => fake()->sentence(4),
            'description' => fake()->paragraphs(2, true),
            'priority' => TicketPriority::cases()[array_rand(TicketPriority::cases())],
            'created_at' => now()->subDays(5),
            'resolved_at' => now()->subDay(3),
            'closed_at' => now(),
        ];
    }
}
