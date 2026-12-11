CREATE TABLE t_staff_notifications (
    notification_id BIGINT NOT NULL AUTO_INCREMENT,
    staff_no INT NOT NULL,
    notification_type INT NOT NULL,
    message VARCHAR(500) NOT NULL,
    read_at DATETIME NULL DEFAULT NULL,
    create_date DATETIME NOT NULL,
    create_user VARCHAR(50) NOT NULL,
    last_modify DATETIME NOT NULL,
    last_modify_user VARCHAR(50) NOT NULL,
    PRIMARY KEY (notification_id),
    KEY idx_staff_notifications_unread (staff_no, read_at, create_date, notification_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
