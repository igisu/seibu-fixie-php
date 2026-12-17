<?php

namespace App\Models\Data;

use CodeIgniter\Database\BaseConnection;
use RuntimeException;
use Throwable;

final class ShiftPublication
{
    private const SHIFT_PUBLISHED = 1;

    public function __construct(private BaseConnection $db) {}

    public function publish(string $month, int $type, int $revision, string $actor, string $timestamp): bool
    {
        $lock = null;
        $transaction = false;

        try {
            if (!preg_match('/\A[0-9]{4}(0[1-9]|1[0-2])\z/', $month) || mb_strlen($actor) > 50) {
                throw new RuntimeException('Invalid publication fields');
            }

            // Serialize every notification writer for this schema, including different shift types.
            $lockName = $this->query(
                "SELECT CONCAT('fixie-notify:', LEFT(SHA2(DATABASE(), 256), 48)) AS lock_name",
            )->getRow()->lock_name;
            if ((int) $this->query('SELECT GET_LOCK(?, 10) AS acquired', [$lockName])->getRow()->acquired !== 1) {
                throw new RuntimeException('Notification lock unavailable');
            }
            $lock = $lockName;

            $engines = $this->query(
                "SELECT COUNT(*) AS total FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = DATABASE() AND ENGINE = 'InnoDB'
                   AND TABLE_NAME IN ('t_shift', 'm_shift_type', 't_staff_notifications')",
            )->getRow();
            if ((int) $engines->total !== 3 || !$this->db->transBegin()) {
                throw new RuntimeException('Transactional publication unavailable');
            }
            $transaction = true;

            $shiftType = $this->query(
                'SELECT shift_type_name FROM m_shift_type WHERE shift_type_cd = ? FOR UPDATE',
                [$type],
            )->getRow();
            $shift = $this->query(
                'SELECT open_flg FROM t_shift
                 WHERE shift_ym = ? AND shift_type_cd = ? AND rev = ? AND disabled_flg = 0 FOR UPDATE',
                [$month, $type, $revision],
            )->getRow();
            if ($shiftType === null || $shift === null) {
                throw new RuntimeException('Publication target unavailable');
            }

            if ((int) $shift->open_flg !== 1) {
                $this->query(
                    'UPDATE t_shift SET open_flg = 0 WHERE shift_ym = ? AND shift_type_cd = ? AND open_flg = 1',
                    [$month, $type],
                );
                $this->query(
                    'UPDATE t_shift SET open_flg = 1, last_modify = ?, last_modify_user = ?
                     WHERE shift_ym = ? AND shift_type_cd = ? AND rev = ? AND disabled_flg = 0',
                    [$timestamp, $actor, $month, $type, $revision],
                );

                $message = substr($month, 0, 4) . '年' . substr($month, 4, 2)
                    . '月 業務グループ「' . $shiftType->shift_type_name . '」のシフト表が新規公開されました';
                $this->notifyStaff($month, $type, $revision, $message, $actor, $timestamp);
            }

            if (!$this->db->transCommit()) {
                throw new RuntimeException('Publication commit failed');
            }
            $transaction = false;
            return true;
        } catch (Throwable $error) {
            log_message('error', 'Shift publication failed (month={month}, type={type}, revision={revision}, error={error})', [
                'month' => $month,
                'type' => $type,
                'revision' => $revision,
                'error' => $error::class,
            ]);
            return false;
        } finally {
            try {
                if ($transaction && !$this->db->transRollback()) {
                    throw new RuntimeException('Publication rollback failed');
                }
                if (
                    $lock !== null
                    && (int) $this->query('SELECT RELEASE_LOCK(?) AS released', [$lock])->getRow()->released !== 1
                ) {
                    throw new RuntimeException('Notification lock release failed');
                }
            } catch (Throwable) {
                // Closing the connection releases the advisory lock and any outstanding transaction.
                $this->db->close();
                log_message('error', 'Shift publication connection cleanup failed');
            }
        }
    }

    private function notifyStaff(
        string $month,
        int $type,
        int $revision,
        string $message,
        string $actor,
        string $timestamp,
    ): void {
        if (mb_strlen($message) > 500) {
            throw new RuntimeException('Notification message exceeds column size');
        }
        $staff = $this->query(
            'SELECT DISTINCT snapshot.staff_no FROM t_shift_staff AS snapshot
             INNER JOIN m_staff AS staff ON staff.staff_no = snapshot.staff_no AND staff.disabled_flg = 0
             WHERE snapshot.shift_ym = ? AND snapshot.shift_type_cd = ? AND snapshot.rev = ?
             ORDER BY snapshot.staff_no',
            [$month, $type, $revision],
        )->getResultArray();

        if ($staff === []) {
            return;
        }

        $maxId = (int) $this->query(
            'SELECT COALESCE(MAX(notification_id), 0) AS max_id FROM t_staff_notifications',
        )->getRow()->max_id;
        if (PHP_INT_SIZE < 8 || $maxId > PHP_INT_MAX - count($staff)) {
            throw new RuntimeException('Notification ID range exhausted');
        }

        $table = $this->db->table('t_staff_notifications');
        foreach ($staff as $row) {
            if (!$table->insert([
                'notification_id' => ++$maxId,
                'staff_no' => $row['staff_no'],
                'notification_type' => self::SHIFT_PUBLISHED,
                'message' => $message,
                'read_at' => null,
                'create_date' => $timestamp,
                'create_user' => $actor,
                'last_modify' => $timestamp,
                'last_modify_user' => $actor,
            ])) {
                throw new RuntimeException('Notification insert failed');
            }
        }
    }

    private function query(string $sql, array $binds = []): mixed
    {
        $result = $this->db->query($sql, $binds);
        if ($result === false) {
            throw new RuntimeException('Publication query failed');
        }
        return $result;
    }
}
