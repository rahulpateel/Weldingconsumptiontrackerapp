-- CodeIgniter 3 Database Session Table
USE welding_tracker;

CREATE TABLE IF NOT EXISTS `ci_sessions` (
    `id`         VARCHAR(128) NOT NULL,
    `ip_address` VARCHAR(45)  NOT NULL,
    `timestamp`  INT(10) UNSIGNED NOT NULL DEFAULT 0,
    `data`       BLOB NOT NULL,
    KEY `ci_sessions_timestamp` (`timestamp`)
);
