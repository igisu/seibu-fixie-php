<?php

use App\Models\Data\ShiftPublication;
use Tests\Support\Libraries\NotificationDatabase;

require 'vendor/codeigniter4/framework/system/Test/bootstrap.php';

echo "ready\n";
flush();
$db = NotificationDatabase::connect();
$result = (new ShiftPublication($db))->publish('202701', (int) $argv[1], 1, '公開者', '2027-01-01 09:00:00');
echo $result ? "published\n" : "failed\n";
$db->close();
exit($result ? 0 : 1);
