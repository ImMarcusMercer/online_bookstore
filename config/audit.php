<?php

return [
    'excluded_fields' => [
        'password',
        'remember_token',
        'token',
        'payment_details',
        'otp_code',
        'recovery_codes',
    ],
    'retention' => [
        'online_years' => 1,
        'archive_years' => 5,
    ],
    'archive_disk' => env('AUDIT_ARCHIVE_DISK', 'local'),
    'critical_events' => [
        'manual_backup_failed',
        'permission_changed',
        'role_assigned',
        'admin_action',
    ],
];
