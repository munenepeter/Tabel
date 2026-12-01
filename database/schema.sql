-- Default Tabel application schema
-- Compatible with MySQL / MariaDB

-- Create the database yourself first (DB_DATABASE in .env), e.g.:
--   CREATE DATABASE tabel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- `php tabel migrate` runs this file on the configured connection (MySQL, or SQLite after an
-- automatic translation). Keep every statement idempotent (IF NOT EXISTS).

-- -----------------------------------------------------------------------------
-- users
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `username`   VARCHAR(32)     NOT NULL,
    `email`      VARCHAR(255)    NOT NULL,
    `password`   VARCHAR(255)    NOT NULL,
    `role`       VARCHAR(32)     NOT NULL DEFAULT 'user',
                                 -- e.g. 'user', 'admin', 'mod'
    `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                          ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique`    (`email`),
    UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
