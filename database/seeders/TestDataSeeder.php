<?php

namespace Database\Seeders;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Risk;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $users = $this->createUsers();
        $adMigration = $this->createActiveDirectoryMigration($users);
        $this->createNetworkRefresh($users);
        $studentPortal = $this->createStudentPortalRedesign($users);
        $this->createDrProject($users);
        $this->createCompletedProject($users);
        $this->createDraftProject($users);

        // Cross-project dependency: Student Portal needs Entra ID auth from AD Migration
        $studentPortal->blockedBy()->attach($adMigration);
    }

    private function createUsers(): array
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin2x',
            'email' => 'admin2x@example.test',
            'password' => bcrypt('secret'),
            'forenames' => 'Jenny',
            'surname' => 'MacAdmin',
        ]);

        $pmLead = User::factory()->create([
            'username' => 'user2x',
            'email' => 'user2x@example.test',
            'password' => bcrypt('secret'),
            'forenames' => 'Olivia',
            'surname' => 'McUser',
        ]);

        $infraLead = User::factory()->create([
            'username' => 'rthompson',
            'email' => 'rthompson@example.test',
            'password' => bcrypt('secret'),
            'forenames' => 'Rachel',
            'surname' => 'Thompson',
        ]);

        $devLead = User::factory()->create([
            'username' => 'mkaur',
            'email' => 'mkaur@example.test',
            'password' => bcrypt('secret'),
            'forenames' => 'Manpreet',
            'surname' => 'Kaur',
        ]);

        $netEng = User::factory()->create([
            'username' => 'dcampbell',
            'email' => 'dcampbell@example.test',
            'password' => bcrypt('secret'),
            'forenames' => 'Douglas',
            'surname' => 'Campbell',
        ]);

        $sysAdmin = User::factory()->create([
            'username' => 'fwilson',
            'email' => 'fwilson@example.test',
            'password' => bcrypt('secret'),
            'forenames' => 'Fiona',
            'surname' => 'Wilson',
        ]);

        $secOfficer = User::factory()->create([
            'username' => 'jchen',
            'email' => 'jchen@example.test',
            'password' => bcrypt('secret'),
            'forenames' => 'James',
            'surname' => 'Chen',
        ]);

        $serviceDesk = User::factory()->create([
            'username' => 'apatterson',
            'email' => 'apatterson@example.test',
            'password' => bcrypt('secret'),
            'forenames' => 'Amy',
            'surname' => 'Patterson',
        ]);

        return compact('admin', 'pmLead', 'infraLead', 'devLead', 'netEng', 'sysAdmin', 'secOfficer', 'serviceDesk');
    }

    /**
     * A big, active project that's going well (Green RAG).
     * Has milestones, tasks in various states, some risks.
     */
    private function createActiveDirectoryMigration(array $users): Project
    {
        $project = Project::factory()->active()->create([
            'name' => 'Active Directory to Entra ID Migration',
            'code' => 'AD-2026',
            'description' => 'Migrate on-premises Active Directory to Microsoft Entra ID (Azure AD). Includes conditional access policies, hybrid join device management, and SSO integration for all university applications.',
            'owner_id' => $users['infraLead']->id,
            'rag_status' => 'green',
            'start_date' => now()->subMonths(2),
            'target_end_date' => now()->addMonths(4),
        ]);
        $project->members()->attach([
            $users['admin']->id,
            $users['pmLead']->id,
            $users['sysAdmin']->id,
            $users['secOfficer']->id,
            $users['devLead']->id,
        ]);

        // Milestones
        $m1 = Milestone::create(['project_id' => $project->id, 'name' => 'Discovery and audit', 'target_date' => now()->subMonth(), 'actual_date' => now()->subWeeks(5), 'sort_order' => 1]);
        $m2 = Milestone::create(['project_id' => $project->id, 'name' => 'Pilot group migration (IT staff)', 'target_date' => now()->subWeek(), 'actual_date' => now()->subDays(3), 'sort_order' => 2]);
        $m3 = Milestone::create(['project_id' => $project->id, 'name' => 'Academic staff migration', 'target_date' => now()->addMonths(1), 'sort_order' => 3]);
        $m4 = Milestone::create(['project_id' => $project->id, 'name' => 'Student migration', 'target_date' => now()->addMonths(2), 'sort_order' => 4]);
        $m5 = Milestone::create(['project_id' => $project->id, 'name' => 'On-prem AD decommission', 'target_date' => now()->addMonths(4), 'sort_order' => 5]);

        // Tasks - Discovery (done)
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Audit existing OU structure and GPOs', 'status' => 'done', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->subMonths(1), 't_shirt_size' => 'large', 'sort_order' => 1]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Catalogue all LDAP-integrated applications', 'status' => 'done', 'assignee_id' => $users['devLead']->id, 'due_date' => now()->subMonths(1), 't_shirt_size' => 'medium', 'sort_order' => 2]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Document service accounts and their dependencies', 'status' => 'done', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->subWeeks(5), 't_shirt_size' => 'medium', 'sort_order' => 3]);

        // Tasks - Pilot (in progress)
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Configure Entra Connect sync', 'status' => 'done', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->subWeeks(2), 't_shirt_size' => 'large', 'sort_order' => 4]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Set up conditional access policies', 'status' => 'in_progress', 'assignee_id' => $users['secOfficer']->id, 'due_date' => now()->addDays(3), 't_shirt_size' => 'large', 'sort_order' => 5]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Migrate IT staff accounts to Entra ID', 'status' => 'done', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->subWeek(), 't_shirt_size' => 'medium', 'sort_order' => 6]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Validate SSO for key applications (VLE, email, HR)', 'status' => 'in_progress', 'assignee_id' => $users['devLead']->id, 'due_date' => now()->addDays(5), 't_shirt_size' => 'large', 'sort_order' => 7]);

        // Tasks - Academic staff (upcoming)
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Prepare academic staff comms and training materials', 'status' => 'todo', 'assignee_id' => $users['pmLead']->id, 'due_date' => now()->addWeeks(2), 't_shirt_size' => 'medium', 'sort_order' => 8]);
        $academicMigrate = Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Batch migrate academic staff accounts', 'status' => 'backlog', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->addMonths(1), 't_shirt_size' => 'extra_large', 'sort_order' => 9]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Test faculty-specific applications post-migration', 'status' => 'backlog', 'assignee_id' => $users['devLead']->id, 'due_date' => now()->addMonths(1), 't_shirt_size' => 'large', 'sort_order' => 10]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Draft academic staff migration communications', 'status' => 'in_progress', 'assignee_id' => $users['pmLead']->id, 'due_date' => now()->addWeek(), 't_shirt_size' => 'medium', 'sort_order' => 11]);

        // Blocked-by dependency: can't migrate academics until conditional access is done
        $conditionalAccess = Task::where('title', 'Set up conditional access policies')->first();
        $academicMigrate->blockedBy()->attach($conditionalAccess);

        // Risks
        Risk::create(['project_id' => $project->id, 'title' => 'Legacy applications may not support modern auth', 'description' => 'Several older faculty-specific applications (lab booking, research data portal) use NTLM authentication which Entra ID does not natively support.', 'owner_id' => $users['devLead']->id, 'status' => 'mitigating', 'type' => 'risk']);
        Risk::create(['project_id' => $project->id, 'title' => 'Staff resistance to MFA requirement', 'description' => 'Conditional access policies will mandate MFA for all staff. Past experience suggests some academic staff will push back.', 'owner_id' => $users['infraLead']->id, 'status' => 'open', 'type' => 'risk']);
        Risk::create(['project_id' => $project->id, 'title' => 'Service account password expired during sync', 'description' => 'The Entra Connect sync service account password expired unexpectedly, causing a 4-hour sync outage. Resolved by setting password to never expire.', 'owner_id' => $users['sysAdmin']->id, 'status' => 'closed', 'type' => 'issue']);

        // Activity
        $this->seedActivity($project, $users['infraLead'], ActivityType::Note, 'Project kicked off. Initial discovery phase agreed with stakeholders.', now()->subMonths(2));
        $this->seedActivity($project, $users['sysAdmin'], ActivityType::StatusChange, 'Status changed from Draft to Active', now()->subMonths(2), ['old_status' => 'draft', 'new_status' => 'active']);
        $this->seedActivity($project, $users['devLead'], ActivityType::Note, 'Completed LDAP application audit. Found 23 apps using LDAP, 8 using NTLM, 4 using SAML.', now()->subMonth());
        $this->seedActivity($project, $users['secOfficer'], ActivityType::Decision, 'Decision: MFA will be enforced for all staff from day one. No grace period. Approved by CISO.', now()->subWeeks(3));
        $this->seedActivity($project, $users['sysAdmin'], ActivityType::Note, 'Pilot migration of IT staff complete. 47 accounts migrated, all SSO working.', now()->subDays(3));
        $this->seedActivity($project, $users['infraLead'], ActivityType::Note, 'Steering group update: on track. Academic staff comms being drafted.', now()->subDay());

        return $project;
    }

    /**
     * An amber project that's slipping a bit.
     */
    private function createNetworkRefresh(array $users): void
    {
        $project = Project::factory()->active()->create([
            'name' => 'Campus Network Infrastructure Refresh',
            'code' => 'NET-042',
            'description' => 'Replace ageing Cisco Catalyst switches across three campus buildings with Aruba CX. Includes new wireless APs in lecture theatres and labs.',
            'owner_id' => $users['netEng']->id,
            'rag_status' => 'amber',
            'start_date' => now()->subMonths(3),
            'target_end_date' => now()->addWeeks(3),
        ]);
        $project->members()->attach([
            $users['admin']->id,
            $users['pmLead']->id,
            $users['infraLead']->id,
            $users['serviceDesk']->id,
        ]);

        $m1 = Milestone::create(['project_id' => $project->id, 'name' => 'Building A switch replacement', 'target_date' => now()->subWeeks(4), 'actual_date' => now()->subWeeks(3), 'sort_order' => 1]);
        $m2 = Milestone::create(['project_id' => $project->id, 'name' => 'Building B switch replacement', 'target_date' => now()->subWeek(), 'sort_order' => 2]);
        $m3 = Milestone::create(['project_id' => $project->id, 'name' => 'Building C switch replacement', 'target_date' => now()->addWeeks(2), 'sort_order' => 3]);
        $m4 = Milestone::create(['project_id' => $project->id, 'name' => 'Wireless AP deployment', 'target_date' => now()->addWeeks(3), 'sort_order' => 4]);

        // Building A done
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Rack and stack new switches in Building A comms rooms', 'status' => 'done', 'assignee_id' => $users['netEng']->id, 'due_date' => now()->subWeeks(4), 't_shirt_size' => 'large', 'sort_order' => 1]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Migrate Building A VLANs to new switches', 'status' => 'done', 'assignee_id' => $users['netEng']->id, 'due_date' => now()->subWeeks(4), 't_shirt_size' => 'medium', 'sort_order' => 2]);

        // Building B - in progress, slightly behind
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Rack and stack new switches in Building B', 'status' => 'done', 'assignee_id' => $users['netEng']->id, 'due_date' => now()->subWeeks(2), 't_shirt_size' => 'large', 'sort_order' => 3]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Migrate Building B VLANs', 'status' => 'in_progress', 'assignee_id' => $users['netEng']->id, 'due_date' => now()->subDays(3), 't_shirt_size' => 'medium', 'sort_order' => 4]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Test PoE for IP phones in Building B', 'status' => 'todo', 'assignee_id' => $users['netEng']->id, 'due_date' => now()->addDays(2), 't_shirt_size' => 'small', 'sort_order' => 5]);

        // Building C - upcoming
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Schedule Building C weekend maintenance window', 'status' => 'todo', 'assignee_id' => $users['pmLead']->id, 'due_date' => now()->addWeek(), 't_shirt_size' => 'small', 'sort_order' => 6]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Rack and stack new switches in Building C', 'status' => 'backlog', 'assignee_id' => $users['netEng']->id, 'due_date' => now()->addWeeks(2), 't_shirt_size' => 'large', 'sort_order' => 7]);

        // Wireless
        Task::create(['project_id' => $project->id, 'milestone_id' => $m4->id, 'title' => 'Survey lecture theatres for AP placement', 'status' => 'in_progress', 'assignee_id' => $users['netEng']->id, 'due_date' => now()->addDays(5), 't_shirt_size' => 'medium', 'sort_order' => 8]);

        // Task dependency: can't migrate Building B VLANs until Building A is done
        $buildingAVlans = Task::where('title', 'Migrate Building A VLANs to new switches')->first();
        $buildingBVlans = Task::where('title', 'Migrate Building B VLANs')->first();
        $buildingBVlans->blockedBy()->attach($buildingAVlans);

        // Task dependency: can't test PoE until VLAN migration is done
        $testPoE = Task::where('title', 'Test PoE for IP phones in Building B')->first();
        $testPoE->blockedBy()->attach($buildingBVlans);

        // Risks
        Risk::create(['project_id' => $project->id, 'title' => 'Supply chain delay on Aruba 6300M switches', 'description' => 'Distributor has flagged a 2-week delay on the 6300M units needed for Building C. May push the project end date.', 'owner_id' => $users['netEng']->id, 'status' => 'open', 'type' => 'issue']);
        Risk::create(['project_id' => $project->id, 'title' => 'Building B maintenance window too short', 'description' => 'The agreed 4-hour maintenance window may not be sufficient for the VLAN migration given the number of trunk ports.', 'owner_id' => $users['infraLead']->id, 'status' => 'mitigating', 'type' => 'risk']);

        $this->seedActivity($project, $users['netEng'], ActivityType::Note, 'Building A complete. Minor issue with PoE budget on floor 3 stack — resolved by upgrading PSU.', now()->subWeeks(3));
        $this->seedActivity($project, $users['netEng'], ActivityType::Note, 'Building B VLAN migration started. Hit a snag with legacy printer VLANs.', now()->subDays(3));
        $this->seedActivity($project, $users['infraLead'], ActivityType::Decision, 'Decision: escalate Aruba supply chain issue to procurement. Explore alternative models as contingency.', now()->subDay());
        $this->seedActivity($project, $users['infraLead'], ActivityType::StatusChange, 'RAG status changed from Green to Amber', now()->subDay(), ['old_rag_status' => 'green', 'new_rag_status' => 'amber']);
    }

    /**
     * A red project — overdue, struggling.
     */
    private function createStudentPortalRedesign(array $users): Project
    {
        $project = Project::factory()->active()->create([
            'name' => 'Student Portal Redesign',
            'code' => 'SPR-018',
            'description' => 'Complete redesign of the student self-service portal. Replace legacy PHP application with modern Laravel/Livewire stack. Must be live before September intake.',
            'owner_id' => $users['devLead']->id,
            'rag_status' => 'red',
            'start_date' => now()->subMonths(4),
            'target_end_date' => now()->subWeeks(2),
        ]);
        $project->members()->attach([
            $users['pmLead']->id,
            $users['serviceDesk']->id,
            $users['admin']->id,
        ]);

        $m1 = Milestone::create(['project_id' => $project->id, 'name' => 'Requirements sign-off', 'target_date' => now()->subMonths(3), 'actual_date' => now()->subMonths(2), 'sort_order' => 1]);
        $m2 = Milestone::create(['project_id' => $project->id, 'name' => 'Beta release to student reps', 'target_date' => now()->subMonth(), 'sort_order' => 2]);
        $m3 = Milestone::create(['project_id' => $project->id, 'name' => 'Go-live', 'target_date' => now()->subWeeks(2), 'sort_order' => 3]);

        // Tasks - various states, some overdue
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Gather requirements from student services', 'status' => 'done', 'assignee_id' => $users['pmLead']->id, 'due_date' => now()->subMonths(3), 't_shirt_size' => 'medium', 'sort_order' => 1]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'UX wireframes and prototype', 'status' => 'done', 'assignee_id' => $users['devLead']->id, 'due_date' => now()->subMonths(2), 't_shirt_size' => 'large', 'sort_order' => 2]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Build course enrolment module', 'status' => 'done', 'assignee_id' => $users['devLead']->id, 'due_date' => now()->subMonths(1), 't_shirt_size' => 'extra_large', 'sort_order' => 3]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Build timetable integration', 'status' => 'in_progress', 'assignee_id' => $users['pmLead']->id, 'due_date' => now()->subWeeks(3), 't_shirt_size' => 'extra_large', 'sort_order' => 4]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Build assessment results display', 'status' => 'in_progress', 'assignee_id' => $users['devLead']->id, 'due_date' => now()->subWeek(), 't_shirt_size' => 'large', 'sort_order' => 5]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Accessibility audit (WCAG 2.2 AA)', 'status' => 'blocked', 'assignee_id' => $users['pmLead']->id, 'due_date' => now()->subDays(5), 't_shirt_size' => 'large', 'sort_order' => 6]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Penetration testing', 'status' => 'backlog', 'assignee_id' => $users['secOfficer']->id, 'due_date' => now()->addWeeks(2), 't_shirt_size' => 'medium', 'sort_order' => 7]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Data migration from legacy portal', 'status' => 'backlog', 'assignee_id' => $users['devLead']->id, 'due_date' => now()->addWeeks(3), 't_shirt_size' => 'extra_large', 'sort_order' => 8]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Staff training on new portal admin', 'status' => 'backlog', 'assignee_id' => $users['serviceDesk']->id, 'due_date' => now()->addWeeks(4), 't_shirt_size' => 'small', 'sort_order' => 9]);

        // Task dependency: accessibility audit blocked until timetable integration is complete
        $timetableIntegration = Task::where('title', 'Build timetable integration')->first();
        $accessibilityAudit = Task::where('title', 'Accessibility audit (WCAG 2.2 AA)')->first();
        $accessibilityAudit->blockedBy()->attach($timetableIntegration);

        // Risks
        Risk::create(['project_id' => $project->id, 'title' => 'Timetable API undocumented and unstable', 'description' => 'The legacy timetable system has no official API documentation. Current integration relies on reverse-engineered endpoints that break with updates.', 'owner_id' => $users['devLead']->id, 'status' => 'open', 'type' => 'issue']);
        Risk::create(['project_id' => $project->id, 'title' => 'September intake deadline at risk', 'description' => 'Project is 3 weeks behind schedule. If not resolved, students will start term on the legacy portal.', 'owner_id' => $users['pmLead']->id, 'status' => 'open', 'type' => 'risk']);
        Risk::create(['project_id' => $project->id, 'title' => 'Single developer dependency', 'description' => 'All development work sits with one person. If they are unavailable the project stops entirely.', 'owner_id' => $users['pmLead']->id, 'status' => 'open', 'type' => 'risk']);

        $this->seedActivity($project, $users['devLead'], ActivityType::Note, 'Requirements finally signed off after multiple rounds of feedback from student services.', now()->subMonths(2));
        $this->seedActivity($project, $users['devLead'], ActivityType::Note, 'Timetable API is causing major problems. Endpoints change without notice.', now()->subWeeks(3));
        $this->seedActivity($project, $users['pmLead'], ActivityType::Decision, 'Decision: requested additional developer resource from line management. Awaiting approval.', now()->subWeeks(2));
        $this->seedActivity($project, $users['pmLead'], ActivityType::StatusChange, 'RAG status changed from Amber to Red', now()->subWeeks(2), ['old_rag_status' => 'amber', 'new_rag_status' => 'red']);
        $this->seedActivity($project, $users['devLead'], ActivityType::Note, 'Accessibility audit blocked until timetable integration is complete.', now()->subWeek());
        $this->seedActivity($project, $users['pmLead'], ActivityType::Note, 'Escalated to IT Director. Proposal to push go-live to October half-term.', now()->subDays(2));

        return $project;
    }

    /**
     * A smaller project — disaster recovery planning.
     */
    private function createDrProject(array $users): void
    {
        $project = Project::factory()->active()->create([
            'name' => 'Disaster Recovery Plan Update',
            'code' => 'DR-2026',
            'description' => 'Annual review and update of IT disaster recovery procedures. Includes tabletop exercise with senior leadership.',
            'owner_id' => $users['secOfficer']->id,
            'rag_status' => 'green',
            'start_date' => now()->subWeeks(2),
            'target_end_date' => now()->addMonths(1),
        ]);
        $project->members()->attach([$users['infraLead']->id, $users['sysAdmin']->id]);

        $m1 = Milestone::create(['project_id' => $project->id, 'name' => 'Documentation review', 'target_date' => now()->addWeeks(1), 'sort_order' => 1]);
        $m2 = Milestone::create(['project_id' => $project->id, 'name' => 'Tabletop exercise', 'target_date' => now()->addWeeks(3), 'sort_order' => 2]);

        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Review and update RPO/RTO targets', 'status' => 'in_progress', 'assignee_id' => $users['secOfficer']->id, 'due_date' => now()->addDays(5), 't_shirt_size' => 'medium', 'sort_order' => 1]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Verify backup restoration procedures', 'status' => 'todo', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->addWeek(), 't_shirt_size' => 'large', 'sort_order' => 2]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Update contact tree and escalation paths', 'status' => 'todo', 'assignee_id' => $users['infraLead']->id, 'due_date' => now()->addWeek(), 't_shirt_size' => 'small', 'sort_order' => 3]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Schedule tabletop exercise with leadership team', 'status' => 'backlog', 'assignee_id' => $users['secOfficer']->id, 'due_date' => now()->addWeeks(2), 't_shirt_size' => 'small', 'sort_order' => 4]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Prepare tabletop scenario and inject cards', 'status' => 'backlog', 'assignee_id' => $users['secOfficer']->id, 'due_date' => now()->addWeeks(2), 't_shirt_size' => 'medium', 'sort_order' => 5]);

        Risk::create(['project_id' => $project->id, 'title' => 'Leadership availability for tabletop', 'description' => 'Several senior managers have diary clashes in the target window. May need to reschedule.', 'owner_id' => $users['secOfficer']->id, 'status' => 'open', 'type' => 'risk']);

        $this->seedActivity($project, $users['secOfficer'], ActivityType::Note, 'Starting annual DR plan review. Last update was 14 months ago.', now()->subWeeks(2));
    }

    /**
     * A completed project to show the full lifecycle.
     */
    private function createCompletedProject(array $users): void
    {
        $project = Project::factory()->create([
            'name' => 'Email System Migration to M365',
            'code' => 'EML-001',
            'description' => 'Migration from on-premises Exchange 2016 to Microsoft 365. Completed ahead of schedule.',
            'owner_id' => $users['pmLead']->id,
            'status' => 'completed',
            'rag_status' => 'green',
            'start_date' => now()->subMonths(8),
            'target_end_date' => now()->subMonths(2),
            'actual_end_date' => now()->subMonths(3),
        ]);
        $project->members()->attach([$users['sysAdmin']->id, $users['infraLead']->id, $users['serviceDesk']->id]);

        $m1 = Milestone::create(['project_id' => $project->id, 'name' => 'Pilot migration', 'target_date' => now()->subMonths(6), 'actual_date' => now()->subMonths(6), 'sort_order' => 1]);
        $m2 = Milestone::create(['project_id' => $project->id, 'name' => 'Full migration', 'target_date' => now()->subMonths(4), 'actual_date' => now()->subMonths(4), 'sort_order' => 2]);
        $m3 = Milestone::create(['project_id' => $project->id, 'name' => 'Exchange decommission', 'target_date' => now()->subMonths(2), 'actual_date' => now()->subMonths(3), 'sort_order' => 3]);

        Task::create(['project_id' => $project->id, 'milestone_id' => $m1->id, 'title' => 'Configure M365 tenant', 'status' => 'done', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->subMonths(7), 't_shirt_size' => 'large', 'sort_order' => 1]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Batch migrate all mailboxes', 'status' => 'done', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->subMonths(4), 't_shirt_size' => 'extra_large', 'sort_order' => 2]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m2->id, 'title' => 'Update MX records and mail flow', 'status' => 'done', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->subMonths(4), 't_shirt_size' => 'medium', 'sort_order' => 3]);
        Task::create(['project_id' => $project->id, 'milestone_id' => $m3->id, 'title' => 'Decommission Exchange 2016 servers', 'status' => 'done', 'assignee_id' => $users['sysAdmin']->id, 'due_date' => now()->subMonths(3), 't_shirt_size' => 'medium', 'sort_order' => 4]);

        $this->seedActivity($project, $users['pmLead'], ActivityType::Note, 'Project completed ahead of schedule. Zero data loss during migration.', now()->subMonths(3));
        $this->seedActivity($project, $users['pmLead'], ActivityType::StatusChange, 'Status changed from Active to Completed', now()->subMonths(3), ['old_status' => 'active', 'new_status' => 'completed']);
    }

    /**
     * A draft project that's still being scoped.
     */
    private function createDraftProject(array $users): void
    {
        $project = Project::factory()->create([
            'name' => 'VoIP System Replacement',
            'code' => 'VOIP-001',
            'description' => 'Replace legacy Avaya phone system with Teams Calling. Early scoping phase — costs and timelines TBC.',
            'owner_id' => $users['infraLead']->id,
            'status' => 'draft',
            'rag_status' => 'green',
            'start_date' => null,
            'target_end_date' => null,
        ]);
        $project->members()->attach([$users['netEng']->id]);

        $this->seedActivity($project, $users['infraLead'], ActivityType::Note, 'Initial scoping meeting held. Avaya maintenance contract expires March 2027.', now()->subDays(3));
        $this->seedActivity($project, $users['infraLead'], ActivityType::Decision, 'Decision: proceed with Teams Calling evaluation. Requesting vendor demos.', now()->subDay());
    }

    private function seedActivity(Project $project, User $causer, ActivityType $type, string $description, $createdAt, ?array $metadata = null): void
    {
        Activity::create([
            'subject_type' => Project::class,
            'subject_id' => $project->id,
            'project_id' => $project->id,
            'causer_id' => $causer->id,
            'type' => $type,
            'description' => $description,
            'metadata' => $metadata,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
