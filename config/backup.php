<?php

return [
    'retention_days' => (int) env('BACKUP_RETENTION_DAYS', 30),
    'mysql_dump' => env('BACKUP_MYSQL_DUMP'),
    'mysql_client' => env('BACKUP_MYSQL_CLIENT'),
    'timeout' => (int) env('BACKUP_TIMEOUT', 600),
];
