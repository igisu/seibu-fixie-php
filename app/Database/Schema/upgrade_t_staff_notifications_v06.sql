-- Apply once if the supplied table exists and the unread index is absent.
ALTER TABLE t_staff_notifications
    ADD KEY idx_staff_notifications_unread (staff_no, read_at, create_date, notification_id);
