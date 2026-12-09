<?php

namespace Database\Seeders;

use App\Models\Security\Permission;
use App\Models\Security\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Employees
            ['module' => 'employees', 'slug' => 'employees.view', 'name' => 'View All Employees'],
            ['module' => 'employees', 'slug' => 'employees.view_own', 'name' => 'View Own Employee Profile'],
            ['module' => 'employees', 'slug' => 'employees.create', 'name' => 'Create Employees'],
            ['module' => 'employees', 'slug' => 'employees.edit', 'name' => 'Edit Employees'],
            ['module' => 'employees', 'slug' => 'employees.delete', 'name' => 'Delete Employees'],
            ['module' => 'employees', 'slug' => 'employees.manage_status', 'name' => 'Manage Employment Status'],
            ['module' => 'employees', 'slug' => 'employees.manage_documents', 'name' => 'Upload & Manage Employee Documents'],
            ['module' => 'employees', 'slug' => 'employees.link_user', 'name' => 'Associate Employee With User Account'],
            ['module' => 'employees', 'slug' => 'employees.view_financial', 'name' => 'View Employee Bank & Salary'],
            ['module' => 'employees', 'slug' => 'employees.edit_financial', 'name' => 'Edit Employee Bank & Salary'],

            // HR Lifecycle, Announcements & Holidays
            ['module' => 'hr_lifecycle', 'slug' => 'hr_lifecycle.manage', 'name' => 'Manage Onboarding, Probation, Transfers & Exits'],
            ['module' => 'announcements', 'slug' => 'announcements.view', 'name' => 'View Announcements'],
            ['module' => 'announcements', 'slug' => 'announcements.manage', 'name' => 'Create & Manage Announcements'],
            ['module' => 'holidays', 'slug' => 'holidays.view', 'name' => 'View Holiday Calendar'],
            ['module' => 'holidays', 'slug' => 'holidays.manage', 'name' => 'Manage Holiday Calendar'],
            ['module' => 'hr_settings', 'slug' => 'hr_settings.manage', 'name' => 'Configure Attendance & Leave Rules'],

            // Attendance
            ['module' => 'attendance', 'slug' => 'attendance.own', 'name' => 'Own Check-in/Check-out & Corrections'],
            ['module' => 'attendance', 'slug' => 'attendance.approve_team', 'name' => 'View & Approve Reporting Team Attendance'],
            ['module' => 'attendance', 'slug' => 'attendance.view_all', 'name' => 'View All Employees Attendance & Reports'],
            ['module' => 'attendance', 'slug' => 'attendance.manage', 'name' => 'Manage & Override Any Attendance'],

            // Leave
            ['module' => 'leave', 'slug' => 'leave.own', 'name' => 'Apply & Manage Own Leaves'],
            ['module' => 'leave', 'slug' => 'leave.approve_team', 'name' => 'Approve Reporting Team Leaves'],
            ['module' => 'leave', 'slug' => 'leave.view_all', 'name' => 'View All Leave Applications & Balances'],
            ['module' => 'leave', 'slug' => 'leave.approve_hr', 'name' => 'Final HR Leave Approval'],
            ['module' => 'leave', 'slug' => 'leave.manage_types', 'name' => 'Configure Leave Types'],
            ['module' => 'leave', 'slug' => 'leave.allocate', 'name' => 'Allocate Employee Leave Balances'],

            // Departments
            ['module' => 'departments', 'slug' => 'departments.view', 'name' => 'View Departments'],
            ['module' => 'departments', 'slug' => 'departments.create', 'name' => 'Create Departments'],
            ['module' => 'departments', 'slug' => 'departments.edit', 'name' => 'Edit Departments'],
            ['module' => 'departments', 'slug' => 'departments.delete', 'name' => 'Delete Departments'],

            // Designations
            ['module' => 'designations', 'slug' => 'designations.view', 'name' => 'View Designations'],
            ['module' => 'designations', 'slug' => 'designations.create', 'name' => 'Create Designations'],
            ['module' => 'designations', 'slug' => 'designations.edit', 'name' => 'Edit Designations'],
            ['module' => 'designations', 'slug' => 'designations.delete', 'name' => 'Delete Designations'],

            // Roles & Permissions
            ['module' => 'roles', 'slug' => 'roles.view', 'name' => 'View Roles & Permissions'],
            ['module' => 'roles', 'slug' => 'roles.create', 'name' => 'Create Roles'],
            ['module' => 'roles', 'slug' => 'roles.edit', 'name' => 'Edit Roles & Permissions'],
            ['module' => 'roles', 'slug' => 'roles.delete', 'name' => 'Delete Roles'],

            // Audit Logs
            ['module' => 'audit_logs', 'slug' => 'audit_logs.view', 'name' => 'View Audit Logs'],

            // Invoices & Financial Reports
            ['module' => 'invoices', 'slug' => 'invoices.view', 'name' => 'View Invoices'],
            ['module' => 'invoices', 'slug' => 'invoices.create', 'name' => 'Create Invoices'],
            ['module' => 'invoices', 'slug' => 'invoices.edit', 'name' => 'Edit Invoices & Payments'],
            ['module' => 'invoices', 'slug' => 'invoices.delete', 'name' => 'Delete Invoices'],
            ['module' => 'invoices', 'slug' => 'invoices.reports', 'name' => 'View Invoice Financial Reports'],

            // Payroll & Statutory Compensation
            ['module' => 'payroll', 'slug' => 'payroll.view_own', 'name' => 'View & Download Own Payslips'],
            ['module' => 'payroll', 'slug' => 'payroll.view', 'name' => 'View Payroll Runs & History'],
            ['module' => 'payroll', 'slug' => 'payroll.manage_structures', 'name' => 'Manage Salary Structures, Bonuses & Advances'],
            ['module' => 'payroll', 'slug' => 'payroll.process', 'name' => 'Generate, Calculate & Review Payroll Runs'],
            ['module' => 'payroll', 'slug' => 'payroll.approve', 'name' => 'Approve Monthly Payroll Runs'],
            ['module' => 'payroll', 'slug' => 'payroll.pay', 'name' => 'Record Salary Payments'],
            ['module' => 'payroll', 'slug' => 'payroll.configure', 'name' => 'Configure Indian Statutory & Tax Rules'],
            ['module' => 'payroll', 'slug' => 'payroll.post_accounting', 'name' => 'Post Approved Payroll to Accounting'],

            // Finance & General Ledger (Strictly separate from HR permissions)
            ['module' => 'finance', 'slug' => 'finance.dashboard', 'name' => 'View Finance Dashboard & KPIs'],
            ['module' => 'finance', 'slug' => 'finance.income', 'name' => 'Manage Income & Customer Receipts'],
            ['module' => 'finance', 'slug' => 'finance.expenses', 'name' => 'Manage Expenses, Vendors & Recurring Bills'],
            ['module' => 'finance', 'slug' => 'finance.banking', 'name' => 'Manage Bank, Cash Accounts & Reconciliation'],
            ['module' => 'finance', 'slug' => 'finance.ledger', 'name' => 'Manage Chart of Accounts, GL & Journal Entries'],
            ['module' => 'finance', 'slug' => 'finance.budgets', 'name' => 'Manage Budgets & Variance'],
            ['module' => 'finance', 'slug' => 'finance.reports', 'name' => 'View & Export P&L, Balance Sheet & Cash Flow'],

            // Projects & Tasks
            ['module' => 'projects', 'slug' => 'projects.view_own', 'name' => 'View Assigned Projects & Tasks'],
            ['module' => 'projects', 'slug' => 'projects.view', 'name' => 'View All Projects & Progress Reports'],
            ['module' => 'projects', 'slug' => 'projects.manage', 'name' => 'Create & Manage Projects, Assignments & Tasks'],

            // HR Document Management & Automated Letters
            ['module' => 'hr_documents', 'slug' => 'hr_documents.view', 'name' => 'View HR Documents & History'],
            ['module' => 'hr_documents', 'slug' => 'hr_documents.view_confidential', 'name' => 'View Confidential Salary & Disciplinary Documents'],
            ['module' => 'hr_documents', 'slug' => 'hr_documents.create', 'name' => 'Generate & Edit Draft HR Documents'],
            ['module' => 'hr_documents', 'slug' => 'hr_documents.approve', 'name' => 'Approve or Reject Submitted HR Documents'],
            ['module' => 'hr_documents', 'slug' => 'hr_documents.issue', 'name' => 'Issue Official HR Documents & Email Recipients'],
            ['module' => 'hr_documents', 'slug' => 'hr_documents.manage', 'name' => 'Cancel Issued HR Documents & Manage Revisions'],
            ['module' => 'hr_documents', 'slug' => 'hr_documents.templates', 'name' => 'Manage HR Document Templates, Types & Signatories'],
            ['module' => 'hr_documents', 'slug' => 'hr_documents.view_own', 'name' => 'View & Download Own Issued HR Documents'],

            // CMS & Site Management
            ['module' => 'cms', 'slug' => 'cms.manage', 'name' => 'Manage Website CMS & Settings'],
        ];

        $permissionMap = [];
        foreach ($permissions as $item) {
            $perm = Permission::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'module' => $item['module'],
                    'name' => $item['name'],
                ]
            );
            $permissionMap[$perm->slug] = $perm->id;
        }

        $roles = [
            [
                'slug' => 'super-admin',
                'name' => 'Super Admin',
                'description' => 'Full unrestricted access across all ERP, HR, Attendance, Leave, Billing, and CMS modules.',
                'can_access_admin' => true,
                'is_system' => true,
                'permissions' => array_keys($permissionMap),
            ],
            [
                'slug' => 'hr-manager',
                'name' => 'HR Manager',
                'description' => 'Full HR lifecycle, attendance, leave approvals, documents, bank/salary details, departments, and designations.',
                'can_access_admin' => true,
                'is_system' => false,
                'permissions' => [
                    'employees.view', 'employees.view_own', 'employees.create', 'employees.edit',
                    'employees.delete', 'employees.manage_status', 'employees.manage_documents',
                    'employees.link_user', 'employees.view_financial', 'employees.edit_financial',
                    'hr_lifecycle.manage', 'announcements.view', 'announcements.manage',
                    'holidays.view', 'holidays.manage', 'hr_settings.manage',
                    'attendance.own', 'attendance.approve_team', 'attendance.view_all', 'attendance.manage',
                    'leave.own', 'leave.approve_team', 'leave.view_all', 'leave.approve_hr',
                    'leave.manage_types', 'leave.allocate',
                    'departments.view', 'departments.create', 'departments.edit', 'departments.delete',
                    'designations.view', 'designations.create', 'designations.edit', 'designations.delete',
                    'audit_logs.view',
                    'payroll.view_own', 'payroll.view', 'payroll.manage_structures', 'payroll.process', 'payroll.configure',
                    'projects.view_own', 'projects.view', 'projects.manage',
                    'hr_documents.view', 'hr_documents.view_confidential', 'hr_documents.create',
                    'hr_documents.approve', 'hr_documents.issue', 'hr_documents.manage',
                    'hr_documents.templates', 'hr_documents.view_own',
                ],
            ],
            [
                'slug' => 'hr-executive',
                'name' => 'HR Executive',
                'description' => 'Standard HR operations without access to confidential bank or salary information.',
                'can_access_admin' => true,
                'is_system' => false,
                'permissions' => [
                    'employees.view', 'employees.view_own', 'employees.create', 'employees.edit',
                    'employees.manage_status', 'employees.manage_documents',
                    'hr_lifecycle.manage', 'announcements.view', 'announcements.manage',
                    'holidays.view', 'holidays.manage',
                    'attendance.own', 'attendance.view_all',
                    'leave.own', 'leave.view_all', 'leave.allocate',
                    'departments.view', 'designations.view',
                    'payroll.view_own',
                    'projects.view_own',
                    'hr_documents.view', 'hr_documents.create', 'hr_documents.view_own',
                ],
            ],
            [
                'slug' => 'manager',
                'name' => 'Reporting Manager',
                'description' => 'Manage own HR profile plus attendance corrections and leave approvals for direct reports.',
                'can_access_admin' => true,
                'is_system' => false,
                'permissions' => [
                    'employees.view_own',
                    'announcements.view',
                    'holidays.view',
                    'attendance.own', 'attendance.approve_team',
                    'leave.own', 'leave.approve_team',
                    'payroll.view_own',
                    'projects.view_own', 'projects.view', 'projects.manage',
                    'hr_documents.view_own',
                ],
            ],
            [
                'slug' => 'finance-manager',
                'name' => 'Finance Manager',
                'description' => 'Invoicing, financial reports, employee bank/salary verification, payroll approvals and disbursement.',
                'can_access_admin' => true,
                'is_system' => false,
                'permissions' => [
                    'invoices.view', 'invoices.create', 'invoices.edit', 'invoices.delete', 'invoices.reports',
                    'employees.view', 'employees.view_own', 'employees.view_financial', 'employees.edit_financial',
                    'announcements.view', 'holidays.view', 'attendance.own', 'leave.own',
                    'payroll.view_own', 'payroll.view', 'payroll.manage_structures', 'payroll.process',
                    'payroll.approve', 'payroll.pay', 'payroll.configure', 'payroll.post_accounting',
                    'finance.dashboard', 'finance.income', 'finance.expenses', 'finance.banking',
                    'finance.ledger', 'finance.budgets', 'finance.reports',
                    'projects.view_own', 'projects.view',
                    'hr_documents.view_own',
                ],
            ],
            [
                'slug' => 'employee',
                'name' => 'Employee',
                'description' => 'Self-service access to view own profile, announcements, holidays, attendance, leaves, and payslips.',
                'can_access_admin' => true,
                'is_system' => true,
                'permissions' => [
                    'employees.view_own',
                    'announcements.view',
                    'holidays.view',
                    'attendance.own',
                    'leave.own',
                    'payroll.view_own',
                    'projects.view_own',
                    'hr_documents.view_own',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $permSlugs = $roleData['permissions'];
            unset($roleData['permissions']);

            $role = Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );

            $ids = array_values(array_intersect_key($permissionMap, array_flip($permSlugs)));
            $role->permissions()->sync($ids);
        }

        $superAdminRole = Role::where('slug', 'super-admin')->first();
        if ($superAdminRole) {
            User::where('role', 'administrator')
                ->whereNull('role_id')
                ->update(['role_id' => $superAdminRole->id]);
        }
    }
}
