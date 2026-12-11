<?php

namespace Tests\Support\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

final class NotificationDatabase
{
    public static function connect(bool $debug = true): BaseConnection
    {
        return Database::connect([
            'DBDriver' => 'MySQLi',
            'hostname' => '127.0.0.1',
            'port' => (int) getenv('FIXIE_NOTIFICATION_TEST_PORT'),
            'username' => 'fixie_test',
            'password' => 'fixie_test',
            'database' => 'fixie_notifications_test',
            'charset' => 'utf8mb4',
            'DBCollat' => 'utf8mb4_general_ci',
            'DBDebug' => $debug,
        ], false);
    }

    public static function createNotificationTable(BaseConnection $db): void
    {
        $db->query(file_get_contents(APPPATH . 'Database/Schema/t_staff_notifications.sql'));
    }
}
