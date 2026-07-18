<?php

/*
|--------------------------------------------------------------------------
| Permission Catalog
|--------------------------------------------------------------------------
| Grouped list of every permission an admin can assign to a role.
| Key = permission slug (used in routes via `can:slug` and in Blade @can).
| Value = human label. The wildcard '*' (Administrator) bypasses all checks.
*/

return [
    'Students' => [
        'students.view' => 'View students',
        'students.manage' => 'Add / edit / delete students & admissions',
        'attendance.manage' => 'Take attendance',
    ],
    'Academics' => [
        'exams.manage' => 'Manage exams, quizzes & marks',
        'reportcards.view' => 'View & publish report cards',
        'routines.view' => 'View the class routine',
        'routines.manage' => 'Create & edit the class routine',
    ],
    'Fees' => [
        'fees.manage' => 'Manage invoices & fee reminders',
        'payments.manage' => 'Collect payments',
    ],
    'Communication' => [
        'sms.manage' => 'Send SMS & view SMS logs',
    ],
    'Setup' => [
        'academics.manage' => 'Manage classes, subjects, batches & grades',
        'teachers.manage' => 'Manage teachers',
        'users.manage' => 'Manage users',
        'roles.manage' => 'Manage roles & permissions',
        'settings.manage' => 'Manage settings & branding',
        'backups.manage' => 'Database backup & restore',
    ],
];
