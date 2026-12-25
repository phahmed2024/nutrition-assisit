DROP TABLE IF EXISTS `diet_plan_template_details`;

CREATE TABLE `diet_plan_template_details` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `diet_plan_template_id` BIGINT UNSIGNED NOT NULL,
    `item_id` INT NOT NULL,
    `dose_form_id` INT NOT NULL,
    `quant` DECIMAL(8,2) NOT NULL,
    `meal_id` INT NOT NULL,
    `day_no` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,

    PRIMARY KEY (`id`),

    CONSTRAINT `diet_plan_template_details_template_id_foreign`
        FOREIGN KEY (`diet_plan_template_id`)
        REFERENCES `diet_plan_templates` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `diet_plan_template_meal_notes`;

CREATE TABLE `diet_plan_template_meal_notes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `diet_plan_template_id` BIGINT UNSIGNED NOT NULL,
    `meal_id` BIGINT UNSIGNED NOT NULL,
    `note` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,

    PRIMARY KEY (`id`),

    UNIQUE KEY `diet_plan_template_meal_notes_unique`
        (`diet_plan_template_id`, `meal_id`),

    CONSTRAINT `diet_plan_template_meal_notes_template_id_foreign`
        FOREIGN KEY (`diet_plan_template_id`)
        REFERENCES `diet_plan_templates` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;