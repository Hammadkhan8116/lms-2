<?php
/** Admin portal route guard map (mirrors web.php admin section). */
return [
    'guard' => 'admin',
    'pages' => [
        'dashboard', 'students', 'teachers', 'departments', 'courses', 'semesters',
        'assignments', 'attendance', 'examinations', 'results', 'announcements',
        'reports', 'settings', 'notifications', 'profile',
    ],
];
