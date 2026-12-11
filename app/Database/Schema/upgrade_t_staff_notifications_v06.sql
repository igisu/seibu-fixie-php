-- Apply once to the supplied schema when AUTO_INCREMENT and the unread index are absent.
ALTER TABLE t_staff_notifications
    MODIFY notification_id BIGINT NOT NULL AUTO_INCREMENT COMMENT 'お知らせID',
    ADD KEY idx_staff_notifications_unread (staff_no, read_at, create_date, notification_id);
