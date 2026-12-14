-- Schema-only fixture derived from the user-supplied FIXIE DDL.
CREATE TABLE `m_staff` (
  `staff_no` int(11) NOT NULL,
  `staff_name` varchar(50) NOT NULL,
  `staff_name_abbr` varchar(25) DEFAULT NULL,
  `week_workday` tinyint(3) unsigned DEFAULT NULL,
  `week_holiday` varchar(15) DEFAULT NULL,
  `avoid_stepstone_flg` tinyint(4) NOT NULL DEFAULT '0',
  `twice_work_flg` tinyint(4) NOT NULL DEFAULT '0',
  `weekly_standard_working_time` decimal(4,1) DEFAULT NULL,
  `login_id` varchar(20) DEFAULT NULL,
  `login_pw` varchar(20) DEFAULT NULL,
  `auth_level` tinyint(4) NOT NULL DEFAULT '1',
  `sort` int(11) NOT NULL DEFAULT '1',
  `disabled_flg` tinyint(4) NOT NULL DEFAULT '0',
  `attendance_staff_no` varchar(20) DEFAULT NULL,
  `create_date` datetime DEFAULT NULL,
  `create_user` varchar(50) DEFAULT NULL,
  `last_modify` datetime DEFAULT NULL,
  `last_modify_user` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`staff_no`),
  UNIQUE KEY `login_id` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `m_shift_type` (
  `shift_type_cd` int(11) NOT NULL,
  `shift_type_name` varchar(50) NOT NULL,
  `multi_flg` tinyint(4) NOT NULL DEFAULT '0',
  `assign_method` tinyint(4) NOT NULL DEFAULT '0',
  `planned_working_time` decimal(4,1) DEFAULT NULL,
  `sort` int(11) NOT NULL DEFAULT '1',
  `create_date` datetime DEFAULT NULL,
  `create_user` varchar(50) DEFAULT NULL,
  `last_modify` datetime DEFAULT NULL,
  `last_modify_user` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`shift_type_cd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `t_shift` (
  `shift_ym` varchar(6) NOT NULL,
  `shift_type_cd` int(11) NOT NULL,
  `rev` tinyint(3) unsigned NOT NULL,
  `shift_name` varchar(50) DEFAULT NULL,
  `open_flg` tinyint(4) NOT NULL DEFAULT '0',
  `disabled_flg` tinyint(3) NOT NULL DEFAULT '0',
  `create_date` datetime DEFAULT NULL,
  `create_user` varchar(50) DEFAULT NULL,
  `last_modify` datetime DEFAULT NULL,
  `last_modify_user` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`shift_ym`,`rev`,`shift_type_cd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `t_shift_staff` (
  `shift_ym` varchar(6) NOT NULL,
  `shift_type_cd` int(11) NOT NULL,
  `rev` tinyint(3) unsigned NOT NULL,
  `staff_no` int(11) NOT NULL,
  `ability_cd` int(11) NOT NULL,
  `staff_name` varchar(50) NOT NULL,
  `ability_pt` int(11) NOT NULL DEFAULT '0',
  `priority` tinyint(4) NOT NULL DEFAULT '1',
  `sort` int(11) NOT NULL DEFAULT '1',
  `create_date` datetime DEFAULT NULL,
  `create_user` varchar(50) DEFAULT NULL,
  `last_modify` datetime DEFAULT NULL,
  `last_modify_user` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`shift_ym`,`rev`,`shift_type_cd`,`staff_no`,`ability_cd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `m_staff_ability` (
  `staff_no` int(11) NOT NULL,
  `shift_type_cd` int(11) NOT NULL,
  `ability_cd` int(11) NOT NULL,
  `ability_pt` int(11) NOT NULL DEFAULT '0',
  `priority` tinyint(4) NOT NULL DEFAULT '1',
  `assign_rate` tinyint(3) NOT NULL DEFAULT '0',
  `min_assign_count` tinyint(3) DEFAULT NULL,
  `create_date` datetime DEFAULT NULL,
  `create_user` varchar(50) DEFAULT NULL,
  `last_modify` datetime DEFAULT NULL,
  `last_modify_user` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`staff_no`,`shift_type_cd`,`ability_cd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
