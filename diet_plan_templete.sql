DROP TABLE IF EXISTS `diet_plan_templates`;
CREATE TABLE `diet_plan_templates` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `type` VARCHAR(20) DEFAULT NULL,
    `entry_type` VARCHAR(45) DEFAULT NULL,
    `theraputic_diet_id` INT UNSIGNED DEFAULT NULL,
    `target_cal` INT DEFAULT NULL,
    `total_cal` INT DEFAULT NULL,
    `serving_counts` JSON DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,

    PRIMARY KEY (`id`),

    CONSTRAINT `diet_plan_templates_user_id_foreign`
        FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`)
        ON DELETE CASCADE,

    CONSTRAINT `diet_plan_templates_theraputic_diet_id_foreign`
        FOREIGN KEY (`theraputic_diet_id`)
        REFERENCES `theraputic_diets` (`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;