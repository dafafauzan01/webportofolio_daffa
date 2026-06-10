-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table db_portofolio_daffa.cache: ~4 rows (approximately)
REPLACE INTO `cache` (`key`, `value`, `expiration`) VALUES
	('356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1781053664),
	('356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1781053664;', 1781053664),
	('livewire-rate-limiter:a17961fa74e9275d529f489537f179c05d50c2f3', 'i:1;', 1780979001),
	('livewire-rate-limiter:a17961fa74e9275d529f489537f179c05d50c2f3:timer', 'i:1780979001;', 1780979001);

-- Dumping data for table db_portofolio_daffa.cache_locks: ~0 rows (approximately)

-- Dumping data for table db_portofolio_daffa.contacts: ~2 rows (approximately)
REPLACE INTO `contacts` (`id`, `user_id`, `contact_type`, `contact_value`, `is_public`, `created_at`, `updated_at`) VALUES
	(1, 1, 'WhatsApp', '081234567890', 1, '2026-06-09 16:21:54', '2026-06-09 16:21:54'),
	(2, 1, 'GitHub', 'github.com/daffa', 1, '2026-06-09 16:21:54', '2026-06-09 16:21:54');

-- Dumping data for table db_portofolio_daffa.experiences: ~1 rows (approximately)
REPLACE INTO `experiences` (`id`, `user_id`, `position_title`, `organization_name`, `start_date`, `end_date`, `is_current`, `description`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Fullstack Web Developer Intern', 'PT Tech Studio Indonesia', '2025-01-10', NULL, 1, 'Mengembangkan dan memelihara aplikasi internal perusahaan berbasis Laravel, Tailwind, dan Filament panel.', '2026-06-09 16:21:54', '2026-06-09 16:21:54');

-- Dumping data for table db_portofolio_daffa.failed_jobs: ~0 rows (approximately)

-- Dumping data for table db_portofolio_daffa.jobs: ~0 rows (approximately)

-- Dumping data for table db_portofolio_daffa.job_batches: ~0 rows (approximately)

-- Dumping data for table db_portofolio_daffa.migrations: ~8 rows (approximately)
REPLACE INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_06_09_035819_create_profiles_table', 1),
	(5, '2026_06_09_035819_create_skills_table', 1),
	(6, '2026_06_09_035820_create_contacts_table', 1),
	(7, '2026_06_09_035820_create_experiences_table', 1),
	(8, '2026_06_09_035821_create_projects_table', 1);

-- Dumping data for table db_portofolio_daffa.profiles: ~1 rows (approximately)
REPLACE INTO `profiles` (`id`, `user_id`, `username`, `photo_profile`, `short_bio`, `professional_vision`, `mission`, `location`, `date_of_birth`, `created_at`, `updated_at`) VALUES
	(1, 1, 'daffa_dev', 'portfolio/01KTNACWKVQDD5N8N07QY6AJ8A.jpg', 'Administrator Sistem & Fullstack Web Engineer berpengalaman.', 'Menjadi Full Stack Web Developer Profesional yang andal di industri global.', 'Membangun ekosistem web yang interaktif, aman, dan berkinerja tinggi.', 'Bandung, Indonesia', '2005-08-14', '2026-06-09 16:21:54', '2026-06-09 16:31:35');

-- Dumping data for table db_portofolio_daffa.projects: ~1 rows (approximately)
REPLACE INTO `projects` (`id`, `user_id`, `project_title`, `project_type`, `role`, `client_name`, `start_date`, `end_date`, `is_ongoing`, `description`, `technologies`, `project_url`, `github_url`, `thumbnail`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Web Portfolio System v2', 'Web Application', 'Lead Developer', 'Personal Project', '2026-05-01', '2026-06-08', 0, 'Sistem informasi portofolio dinamis menggunakan arsitektur Laravel terbaru & manajemen Filament admin panel.', 'Laravel, Filament, TailwindCSS, MySQL', 'http://127.0.0.1:8000', 'https://github.com/daffa/portfolio', 'projects/01KTQH2MFXQJQWPM389WNZQNB0.png', '2026-06-09 16:21:54', '2026-06-10 13:06:48');

-- Dumping data for table db_portofolio_daffa.skills: ~3 rows (approximately)
REPLACE INTO `skills` (`id`, `user_id`, `skill_name`, `proficiency_level`, `category`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Laravel Framework', 'Advanced', 'Backend', '2026-06-09 16:21:54', '2026-06-09 16:21:54'),
	(2, 1, 'Tailwind CSS', 'Intermediate', 'Frontend', '2026-06-09 16:21:54', '2026-06-09 16:21:54'),
	(3, 1, 'MySQL Database', 'Advanced', 'Database', '2026-06-09 16:21:54', '2026-06-09 16:21:54');

-- Dumping data for table db_portofolio_daffa.users: ~1 rows (approximately)
REPLACE INTO `users` (`id`, `nama`, `email`, `pasword`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Daffa', 'dafa@gmail.com', '$2y$12$fV6Jh60XrIJHwhTGkgZcUOeubLVLrmauShPteZv57yUooPX6E6CYO', 'vY4m3X8K9R', '2026-06-09 16:21:54', '2026-06-09 16:21:54');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
