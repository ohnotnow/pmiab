<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        [$adminUser, $standardUser] = $this->createUsers();
        $this->createProjects($adminUser, $standardUser);
    }

    private function createUsers(): array
    {
        $adminUser = User::factory()->create([
            'username' => 'admin2x',
            'email' => 'admin2x@example.test',
            'password' => bcrypt('secret'),
            'is_admin' => true,
            'forenames' => 'Jenny',
            'surname' => 'MacAdmin',
        ]);

        $standardUser = User::factory()->create([
            'username' => 'user2x',
            'email' => 'user2x@example.test',
            'password' => bcrypt('secret'),
            'is_admin' => false,
            'forenames' => 'Olivia',
            'surname' => 'McUser',
        ]);

        return [$adminUser, $standardUser];
    }

    private function createProjects(User $adminUser, User $standardUser): void
    {
        $teamMembers = User::factory()->count(3)->create();

        $activeProject = Project::factory()->active()->create([
            'name' => 'PowerFlex Migration',
            'code' => 'PFX-001',
            'owner_id' => $adminUser->id,
            'rag_status' => 'green',
            'start_date' => now()->subMonth(),
            'target_end_date' => now()->addMonths(2),
        ]);
        $activeProject->members()->attach([$standardUser->id, $teamMembers[0]->id, $teamMembers[1]->id]);

        $amberProject = Project::factory()->active()->create([
            'name' => 'Network Refresh',
            'code' => 'NET-042',
            'owner_id' => $standardUser->id,
            'rag_status' => 'amber',
            'start_date' => now()->subMonths(2),
            'target_end_date' => now()->addWeeks(2),
        ]);
        $amberProject->members()->attach([$adminUser->id, $teamMembers[2]->id]);

        $overdueProject = Project::factory()->overdue()->create([
            'name' => 'DNS Cutover',
            'code' => 'DNS-007',
            'owner_id' => $adminUser->id,
            'rag_status' => 'red',
        ]);
        $overdueProject->members()->attach([$standardUser->id]);

        Project::factory()->create([
            'name' => 'Printer Consolidation',
            'code' => 'PRT-099',
            'owner_id' => $teamMembers[0]->id,
            'status' => 'draft',
            'rag_status' => 'green',
        ]);

        Project::factory()->completed()->create([
            'name' => 'Email Migration',
            'code' => 'EML-001',
            'owner_id' => $standardUser->id,
            'rag_status' => 'green',
        ]);
    }
}
