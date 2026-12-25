CREATE TABLE `diet_plan_template_meal_notes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `diet_plan_template_id` bigint unsigned NOT NULL,
  `meal_id` bigint unsigned NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `diet_plan_template_meal_notes_unique` (`diet_plan_template_id`,`meal_id`),
  CONSTRAINT `diet_plan_template_meal_notes_template_id_foreign` FOREIGN KEY (`diet_plan_template_id`) REFERENCES `diet_plan_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci