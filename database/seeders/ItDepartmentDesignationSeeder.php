<?php

namespace Database\Seeders;

use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use Illuminate\Database\Seeder;

class ItDepartmentDesignationSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'code' => 'EXEC',
                'name' => 'Executive Leadership',
                'description' => 'Company leadership, strategic direction, and executive governance.',
                'designations' => [
                    ['code' => 'CEO', 'name' => 'Chief Executive Officer', 'level' => 'Executive', 'description' => 'Leads overall company strategy, growth, and governance.'],
                    ['code' => 'CTO', 'name' => 'Chief Technology Officer', 'level' => 'Executive', 'description' => 'Oversees technology vision, architecture, and R&D.'],
                    ['code' => 'VP-ENG', 'name' => 'VP of Engineering', 'level' => 'Director', 'description' => 'Leads engineering teams, delivery standards, and scalability.'],
                ],
            ],
            [
                'code' => 'ENG',
                'name' => 'Software Engineering',
                'description' => 'Full-stack web, Laravel, SaaS platform, and backend systems engineering.',
                'designations' => [
                    ['code' => 'ENG-INT', 'name' => 'Software Engineering Intern', 'level' => 'Intern', 'description' => 'Assists engineering squads with feature development and bug fixes.'],
                    ['code' => 'JR-DEV', 'name' => 'Junior Software Developer', 'level' => 'Junior', 'description' => 'Builds and maintains application modules under senior guidance.'],
                    ['code' => 'SDE-1', 'name' => 'Full Stack Software Engineer', 'level' => 'Mid-Level', 'description' => 'Develops end-to-end web, API, and database features.'],
                    ['code' => 'SR-SDE', 'name' => 'Senior Software Engineer', 'level' => 'Senior', 'description' => 'Designs resilient services, mentors peers, and leads code reviews.'],
                    ['code' => 'TECH-LEAD', 'name' => 'Tech Lead', 'level' => 'Lead', 'description' => 'Drives technical execution, architecture choices, and squad velocity.'],
                    ['code' => 'ENG-MGR', 'name' => 'Engineering Manager', 'level' => 'Manager', 'description' => 'Manages software delivery teams, appraisals, and technical hiring.'],
                    ['code' => 'SOL-ARCH', 'name' => 'Solutions Architect', 'level' => 'Lead', 'description' => 'Architects enterprise integrations, system blueprints, and security patterns.'],
                ],
            ],
            [
                'code' => 'MOBILE',
                'name' => 'Mobile App Development',
                'description' => 'Native and cross-platform Android & iOS application engineering.',
                'designations' => [
                    ['code' => 'MOB-INT', 'name' => 'Mobile App Development Intern', 'level' => 'Intern', 'description' => 'Learns and assists with Android/iOS mobile app UI and API integration.'],
                    ['code' => 'MOB-DEV', 'name' => 'Mobile App Developer', 'level' => 'Mid-Level', 'description' => 'Builds Android, iOS, and Flutter/React Native client apps.'],
                    ['code' => 'SR-MOB', 'name' => 'Senior Mobile App Developer', 'level' => 'Senior', 'description' => 'Leads mobile architecture, performance tuning, and store releases.'],
                ],
            ],
            [
                'code' => 'AI',
                'name' => 'AI & Data Automation',
                'description' => 'Artificial intelligence integrations, workflow automation, and data engineering.',
                'designations' => [
                    ['code' => 'AI-INT', 'name' => 'AI & Data Automation Intern', 'level' => 'Intern', 'description' => 'Supports prompt workflows, dataset prep, and AI integration prototypes.'],
                    ['code' => 'AI-ENG', 'name' => 'AI / ML Engineer', 'level' => 'Mid-Level', 'description' => 'Implements LLM workflows, automation pipelines, and intelligent APIs.'],
                    ['code' => 'SR-AI', 'name' => 'Senior AI & Automation Engineer', 'level' => 'Senior', 'description' => 'Architects applied AI systems, evaluation harnesses, and data workflows.'],
                ],
            ],
            [
                'code' => 'QA',
                'name' => 'Quality Assurance & Testing',
                'description' => 'Manual, automated, regression, and security quality assurance testing.',
                'designations' => [
                    ['code' => 'QA-INT', 'name' => 'QA & Testing Intern', 'level' => 'Intern', 'description' => 'Executes test cases, bug reproduction, and UI regression checks.'],
                    ['code' => 'QA-ENG', 'name' => 'QA Test Engineer', 'level' => 'Mid-Level', 'description' => 'Executes functional, regression, API, and cross-browser test plans.'],
                    ['code' => 'QA-AUTO', 'name' => 'Senior Automation QA Engineer', 'level' => 'Senior', 'description' => 'Builds end-to-end automated test suites and CI quality gates.'],
                    ['code' => 'QA-LEAD', 'name' => 'QA Lead', 'level' => 'Lead', 'description' => 'Owns release sign-offs, QA processes, and defect triage.'],
                ],
            ],
            [
                'code' => 'DEVOPS',
                'name' => 'DevOps & Cloud Infrastructure',
                'description' => 'Cloud hosting, CI/CD pipelines, server reliability, and infrastructure security.',
                'designations' => [
                    ['code' => 'DEVOPS-INT', 'name' => 'DevOps & Cloud Intern', 'level' => 'Intern', 'description' => 'Assists with server monitoring, deployments, and container automation.'],
                    ['code' => 'DEVOPS-ENG', 'name' => 'DevOps & Cloud Engineer', 'level' => 'Mid-Level', 'description' => 'Maintains CI/CD pipelines, containers, backups, and cloud deployments.'],
                    ['code' => 'SR-SRE', 'name' => 'Senior DevOps / SRE Engineer', 'level' => 'Senior', 'description' => 'Ensures high availability, observability, and infrastructure hardening.'],
                ],
            ],
            [
                'code' => 'DESIGN',
                'name' => 'UI/UX & Product Design',
                'description' => 'Product design, UI/UX wireframing, design systems, and brand creative assets.',
                'designations' => [
                    ['code' => 'UIUX-INT', 'name' => 'UI/UX Design Intern', 'level' => 'Intern', 'description' => 'Supports wireframes, Figma mockups, and visual design components.'],
                    ['code' => 'UIUX-DES', 'name' => 'UI/UX Designer', 'level' => 'Mid-Level', 'description' => 'Creates wireframes, prototypes, and responsive SaaS interfaces.'],
                    ['code' => 'SR-UIUX', 'name' => 'Senior UI/UX Designer', 'level' => 'Senior', 'description' => 'Leads user research, design systems, and usability audits.'],
                    ['code' => 'DES-LEAD', 'name' => 'Design Lead', 'level' => 'Lead', 'description' => 'Oversees visual standards and multi-product UX consistency.'],
                ],
            ],
            [
                'code' => 'PM',
                'name' => 'Project & Product Management',
                'description' => 'Agile delivery, sprint planning, client onboarding, and product roadmaps.',
                'designations' => [
                    ['code' => 'PM-INT', 'name' => 'Business & Product Intern', 'level' => 'Intern', 'description' => 'Assists project managers with documentation, sprint notes, and QA UAT.'],
                    ['code' => 'BA', 'name' => 'Business Analyst', 'level' => 'Mid-Level', 'description' => 'Gathers client requirements, writes specs, and defines acceptance criteria.'],
                    ['code' => 'PM', 'name' => 'Project Manager', 'level' => 'Manager', 'description' => 'Manages project timelines, budgets, client communication, and delivery.'],
                    ['code' => 'PROD-MGR', 'name' => 'Product Manager', 'level' => 'Manager', 'description' => 'Defines product vision, feature prioritization, and release roadmaps.'],
                ],
            ],
            [
                'code' => 'SALES',
                'name' => 'Sales & Business Development',
                'description' => 'Client acquisition, enterprise proposals, partnerships, and account growth.',
                'designations' => [
                    ['code' => 'MKT-INT', 'name' => 'Digital Marketing & BD Intern', 'level' => 'Intern', 'description' => 'Supports lead research, SEO campaigns, and outreach collateral.'],
                    ['code' => 'BDE', 'name' => 'Business Development Executive', 'level' => 'Junior', 'description' => 'Generates leads, qualifies prospects, and schedules discovery calls.'],
                    ['code' => 'BDM', 'name' => 'Business Development Manager', 'level' => 'Manager', 'description' => 'Closes enterprise accounts, agency partnerships, and retainers.'],
                    ['code' => 'SEO-MKT', 'name' => 'Digital Marketing & SEO Specialist', 'level' => 'Mid-Level', 'description' => 'Drives organic growth, campaigns, and inbound lead pipelines.'],
                ],
            ],
            [
                'code' => 'HRFIN',
                'name' => 'HR, Admin & Finance',
                'description' => 'Talent acquisition, people operations, payroll, compliance, and accounting.',
                'designations' => [
                    ['code' => 'HR-INT', 'name' => 'HR Operations Intern', 'level' => 'Intern', 'description' => 'Assists HR with candidate screening, onboarding kits, and attendance records.'],
                    ['code' => 'HR-EXEC', 'name' => 'HR Executive', 'level' => 'Mid-Level', 'description' => 'Handles recruitment, onboarding, attendance, and employee engagement.'],
                    ['code' => 'HR-MGR', 'name' => 'HR Manager', 'level' => 'Manager', 'description' => 'Leads HR policy, talent retention, compliance, and appraisals.'],
                    ['code' => 'ACC-EXEC', 'name' => 'Accounts & Finance Executive', 'level' => 'Mid-Level', 'description' => 'Manages invoicing, GST records, vendor payouts, and ledger entries.'],
                    ['code' => 'FIN-MGR', 'name' => 'Finance Manager', 'level' => 'Manager', 'description' => 'Oversees financial reporting, budgeting, payroll approvals, and audits.'],
                ],
            ],
            [
                'code' => 'INTERN',
                'name' => 'Internship & Trainee Program',
                'description' => 'Dedicated internship, graduate trainee, and industrial training cohort across IT tracks.',
                'designations' => [
                    ['code' => 'INT-SW', 'name' => 'Software Development Intern', 'level' => 'Intern', 'description' => 'Trainee engineer building backend/frontend tasks under mentorship.'],
                    ['code' => 'INT-FS', 'name' => 'Full Stack Trainee Intern', 'level' => 'Intern', 'description' => 'Industrial trainee working across Laravel, APIs, and Blade UI.'],
                    ['code' => 'INT-AI', 'name' => 'AI & Data Science Intern', 'level' => 'Intern', 'description' => 'Internship track focused on AI automation, prompts, and analytics.'],
                    ['code' => 'INT-QA', 'name' => 'QA & Automation Intern', 'level' => 'Intern', 'description' => 'Internship track focused on software testing and test automation.'],
                    ['code' => 'INT-UX', 'name' => 'UI/UX Product Design Intern', 'level' => 'Intern', 'description' => 'Internship track focused on UI design systems and user journeys.'],
                    ['code' => 'INT-MKT', 'name' => 'Marketing & Operations Intern', 'level' => 'Intern', 'description' => 'Internship track supporting digital marketing, content, and sales ops.'],
                ],
            ],
        ];

        foreach ($departments as $deptData) {
            $department = Department::updateOrCreate(
                ['code' => $deptData['code']],
                [
                    'name' => $deptData['name'],
                    'description' => $deptData['description'],
                    'is_active' => true,
                ]
            );

            foreach ($deptData['designations'] as $desigData) {
                Designation::updateOrCreate(
                    ['code' => $desigData['code']],
                    [
                        'department_id' => $department->id,
                        'name' => $desigData['name'],
                        'level' => $desigData['level'],
                        'description' => $desigData['description'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
