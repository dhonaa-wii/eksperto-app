# EKSPERTO database composition

Verified on 2026-12-16 against the local `ekspertoApp` database running MariaDB 10.4.32 through Laravel’s `mysql` connection. Updated on 2026-12-27 for the employer job post tables: the three `2026_12_27_*` migrations were run and rolled back on a MariaDB 10.4.32 copy of the local database, then applied to `ekspertoApp` on 2026-12-27 after a backup (`C:\xampp\backups\ekspertoApp-2026-12-27-before-job-posts.sql`). With them, the schema has **15 tables** from 15 project migrations.

## Table inventory

| Table | Purpose | Primary key |
| --- | --- | --- |
| [users](#users) | Account identity, authentication, profile data, and verification | `id` |
| [sessions](#sessions) | Browser sessions, including authenticated and guest sessions | `id` |
| [password_reset_tokens](#password_reset_tokens) | Password recovery tokens keyed by email address | `email` |
| [jobs](#jobs) | Pending background tasks in the Laravel queue | `id` |
| [job_batches](#job_batches) | Progress and outcomes for batches of background tasks | `id` |
| [failed_jobs](#failed_jobs) | Failed queue tasks and their exceptions | `id` |
| [cache](#cache) | Cached application values and expiration times | `key` |
| [cache_locks](#cache_locks) | Lock ownership and expiration for coordinating concurrent work | `key` |
| [migrations](#migrations) | History of applied Laravel migrations | `id` |
| [service_requests](#service_requests) | Employer job posts | `id` |
| [industries](#industries) | Job industries, seeded from `App\Support\Industries` | `id` |
| [tasks](#tasks) | Tasks within each industry, including "Others" | `id` |
| [skills](#skills) | Skills employers attach to job posts | `id` |
| [service_request_task](#service_request_task) | Tasks chosen for each job post | `service_request_id`, `task_id` |
| [service_request_skill](#service_request_skill) | Skills attached to each job post | `service_request_id`, `skill_id` |
| [job_bookmarks](#job_bookmarks) | Job posts bookmarked by job seekers | `user_id`, `service_request_id` |
| [notifications](#notifications) | Notifications in the header bell | `id` |

## How account data fits together

Each account occupies one `users` row. `account_type` distinguishes personal, company, and institution accounts. A personal account’s active Job Seeker or Employer mode lives in `setup_answers`. Administrative access uses `is_admin`.

Laravel stores `setup_answers` as an encrypted array in a `TEXT` column. Its keys depend on account type, operating mode, and setup progress. Job Seeker data includes address, job preferences, availability, selected work schedules, skills, work experience, and résumé edits. Employer and organization data includes business details and references to verification documents. Profile photos and certificate uploads use private file storage, with paths recorded in the encrypted answers. Passwords are hashed. The organization rejection reason is encrypted.

The three `*_verification_status` columns hold `pending`, `returned` (the applicant must change some parts), `verified`, or `rejected` (final). `application_review` is an encrypted array with the check of each application part (`items`), the dated steps with the administrator’s user id (`history`), and a `revision` number that stops a decision made on an outdated page.

An authenticated session’s `sessions.user_id` identifies `users.id`. A user can have multiple sessions, and guest sessions can have a null `user_id`. Password recovery associates `password_reset_tokens.email` with `users.email`. The account tables declare no foreign key constraints; the job post tables below do.

## How job post data fits together

Each job post is one `service_requests` row owned by `user_id`. It belongs to one `industries` row through `industry_id` and links to its chosen `tasks` through `service_request_task`, and to `skills` through `service_request_skill`. Each industry has its own task list with `unique(industry_id, name)`, so a name such as "Records Organization" can appear under two industries. `tasks.can_be_online` marks tasks that can be done remotely; every industry has an "Others" task that allows online work. `description_template` holds a one-sentence starting description for the post form. Industries and tasks are filled by `Database\Seeders\IndustryTaskSeeder`, which the third migration runs and which is safe to run again.

`price` is the pay for each worker under `pay_type` (fixed, daily, or hourly); the total is not stored. The post form validates every column in `App\Http\Requests\ServiceRequestRequest`: address codes must belong to their parent, `city_code` stays empty for independent cities, the whole address and the map pin are null for online work, the optional pin must be in the Philippines, and `user_id` and `status` are set only by `ServiceRequestController`. New posts leave the legacy columns empty. `scheduled_at` holds Philippine wall-clock time while the app runs in UTC. A `draft` post needs only a title, so its other columns may be empty (`2026_12_27_000004_allow_draft_service_requests.php` made `scheduled_at` and `price` nullable); publishing runs the full checks. The fixed choices are PHP enums in `app/Enums`. The legacy `industry`, `tasks` (JSON), and `location` columns are now nullable and kept for old posts. Existing posts were copied into the new tables with a title made from their task names, fixed pay, 1 worker, on-site work, and status open, or closed when their start had passed in Philippine time. `2026_12_30_000002_reopen_posts_closed_by_the_catalog_migration.php` opened those closed posts again, so they count as expired and can get a new date.

## Column dictionary

The key column lists primary, unique, and ordinary indexes. A dash in the default column means the schema declares no default value.

### users

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | No | — | Primary key, Auto-increment |
| `name` | `varchar(255)` | No | — | — |
| `email` | `varchar(255)` | No | — | Unique |
| `email_verified_at` | `timestamp` | Yes | `NULL` | — |
| `password` | `varchar(255)` | No | — | — |
| `remember_token` | `varchar(100)` | Yes | `NULL` | — |
| `created_at` | `timestamp` | Yes | `NULL` | — |
| `updated_at` | `timestamp` | Yes | `NULL` | — |
| `mobile` | `varchar(24)` | Yes | `NULL` | — |
| `account_type` | `varchar(24)` | Yes | `NULL` | — |
| `terms_accepted_at` | `timestamp` | Yes | `NULL` | — |
| `google_id` | `varchar(255)` | Yes | `NULL` | Unique |
| `verification_digest` | `varchar(255)` | Yes | `NULL` | — |
| `verification_expires_at` | `timestamp` | Yes | `NULL` | — |
| `is_admin` | `tinyint(1)` | No | `0` | — |
| `setup_answers` | `text` | Yes | `NULL` | — |
| `setup_completed_at` | `timestamp` | Yes | `NULL` | — |
| `company_verification_status` | `varchar(255)` | Yes | `NULL` | — |
| `institution_verification_status` | `varchar(255)` | Yes | `NULL` | — |
| `organization_rejection_reason` | `text` | Yes | `NULL` | — |
| `employer_verification_status` | `varchar(255)` | Yes | `NULL` | Indexed |
| `application_review` | `longtext` | Yes | `NULL` | — |

### sessions

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `varchar(255)` | No | — | Primary key |
| `user_id` | `bigint(20) unsigned` | Yes | `NULL` | Indexed |
| `ip_address` | `varchar(45)` | Yes | `NULL` | — |
| `user_agent` | `text` | Yes | `NULL` | — |
| `payload` | `longtext` | No | — | — |
| `last_activity` | `int(11)` | No | — | Indexed |

### password_reset_tokens

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `email` | `varchar(255)` | No | — | Primary key |
| `token` | `varchar(255)` | No | — | — |
| `created_at` | `timestamp` | Yes | `NULL` | — |

### jobs

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | No | — | Primary key, Auto-increment |
| `queue` | `varchar(255)` | No | — | Indexed |
| `payload` | `longtext` | No | — | — |
| `attempts` | `tinyint(3) unsigned` | No | — | — |
| `reserved_at` | `int(10) unsigned` | Yes | `NULL` | — |
| `available_at` | `int(10) unsigned` | No | — | — |
| `created_at` | `int(10) unsigned` | No | — | — |

### job_batches

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `varchar(255)` | No | — | Primary key |
| `name` | `varchar(255)` | No | — | — |
| `total_jobs` | `int(11)` | No | — | — |
| `pending_jobs` | `int(11)` | No | — | — |
| `failed_jobs` | `int(11)` | No | — | — |
| `failed_job_ids` | `longtext` | No | — | — |
| `options` | `mediumtext` | Yes | `NULL` | — |
| `cancelled_at` | `int(11)` | Yes | `NULL` | — |
| `created_at` | `int(11)` | No | — | — |
| `finished_at` | `int(11)` | Yes | `NULL` | — |

### failed_jobs

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | No | — | Primary key, Auto-increment |
| `uuid` | `varchar(255)` | No | — | Unique |
| `connection` | `text` | No | — | — |
| `queue` | `text` | No | — | — |
| `payload` | `longtext` | No | — | — |
| `exception` | `longtext` | No | — | — |
| `failed_at` | `timestamp` | No | `current_timestamp()` | — |

### cache

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `key` | `varchar(255)` | No | — | Primary key |
| `value` | `mediumtext` | No | — | — |
| `expiration` | `int(11)` | No | — | Indexed |

### cache_locks

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `key` | `varchar(255)` | No | — | Primary key |
| `owner` | `varchar(255)` | No | — | — |
| `expiration` | `int(11)` | No | — | Indexed |

### migrations

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `int(10) unsigned` | No | — | Primary key, Auto-increment |
| `migration` | `varchar(255)` | No | — | — |
| `batch` | `int(11)` | No | — | — |

### service_requests

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | No | — | Primary key, Auto-increment |
| `user_id` | `bigint(20) unsigned` | No | — | Foreign key to `users.id`, cascade on delete; index with `status` |
| `title` | `varchar(100)` | Yes | `NULL` | — |
| `industry_id` | `bigint(20) unsigned` | Yes | `NULL` | Foreign key to `industries.id`, restrict on delete |
| `other_task` | `varchar(100)` | Yes | `NULL` | Text for the "Others" task |
| `industry` | `varchar(255)` | Yes | `NULL` | Legacy industry code |
| `tasks` | `longtext` (JSON) | Yes | `NULL` | Legacy task names |
| `location` | `varchar(500)` | Yes | `NULL` | Legacy address text |
| `description` | `text` | Yes | `NULL` | — |
| `scheduled_at` | `datetime` | Yes | `NULL` | Philippine time; empty only on drafts |
| `price` | `decimal(12,2)` | Yes | `NULL` | Pay for each worker, per `pay_type`; empty only on drafts |
| `image_path` | `varchar(255)` | Yes | `NULL` | Private `local` disk path |
| `created_at` | `timestamp` | Yes | `NULL` | — |
| `updated_at` | `timestamp` | Yes | `NULL` | — |
| `experience_level` | `varchar(20)` | Yes | `NULL` | `none`, `some`, `experienced` |
| `work_setup` | `varchar(10)` | Yes | `NULL` | `onsite`, `online` |
| `region_code` | `varchar(12)` | Yes | `NULL` | PSGC code |
| `area_code` | `varchar(12)` | Yes | `NULL` | PSGC province or independent city code |
| `city_code` | `varchar(12)` | Yes | `NULL` | PSGC code; empty for independent cities |
| `barangay_code` | `varchar(12)` | Yes | `NULL` | PSGC code |
| `street` | `varchar(255)` | Yes | `NULL` | Street and landmark |
| `latitude` | `decimal(9,6)` | Yes | `NULL` | Exact map pin, optional; shown to job seekers |
| `longitude` | `decimal(9,6)` | Yes | `NULL` | Exact map pin, optional; shown to job seekers |
| `duration_value` | `smallint(5) unsigned` | Yes | `NULL` | — |
| `duration_unit` | `varchar(10)` | Yes | `NULL` | `hours`, `days` |
| `workers_needed` | `tinyint(3) unsigned` | No | `1` | — |
| `pay_type` | `varchar(10)` | Yes | `NULL` | `fixed`, `daily`, `hourly` |
| `materials` | `varchar(20)` | Yes | `NULL` | `employer`, `worker`, `none_needed` |
| `provides_meals` | `tinyint(1)` | Yes | `NULL` | — |
| `provides_transport` | `tinyint(1)` | Yes | `NULL` | — |
| `status` | `varchar(10)` | No | `open` | `draft`, `open`, `closed` |
| `published_at` | `timestamp` | Yes | `NULL` | UTC; set when the post is first published, empty on drafts. Posts from before 2026-12-29 use `created_at` |

### industries

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | No | — | Primary key, Auto-increment |
| `code` | `varchar(50)` | No | — | Unique; matches `Industries::NAMES` keys |
| `name` | `varchar(255)` | No | — | — |
| `description_template` | `varchar(255)` | Yes | `NULL` | — |
| `is_active` | `tinyint(1)` | No | `1` | — |
| `created_at` | `timestamp` | Yes | `NULL` | — |
| `updated_at` | `timestamp` | Yes | `NULL` | — |

### tasks

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | No | — | Primary key, Auto-increment |
| `industry_id` | `bigint(20) unsigned` | No | — | Foreign key to `industries.id`, restrict on delete; unique with `name` |
| `name` | `varchar(100)` | No | — | Unique with `industry_id` |
| `can_be_online` | `tinyint(1)` | No | `0` | — |
| `description_template` | `varchar(255)` | Yes | `NULL` | — |
| `is_active` | `tinyint(1)` | No | `1` | — |
| `created_at` | `timestamp` | Yes | `NULL` | — |
| `updated_at` | `timestamp` | Yes | `NULL` | — |

### skills

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | No | — | Primary key, Auto-increment |
| `name` | `varchar(50)` | No | — | Unique |
| `created_at` | `timestamp` | Yes | `NULL` | — |
| `updated_at` | `timestamp` | Yes | `NULL` | — |

### service_request_task

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `service_request_id` | `bigint(20) unsigned` | No | — | Primary key with `task_id`; foreign key, cascade on delete |
| `task_id` | `bigint(20) unsigned` | No | — | Primary key with `service_request_id`; foreign key, restrict on delete |

### service_request_skill

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `service_request_id` | `bigint(20) unsigned` | No | — | Primary key with `skill_id`; foreign key, cascade on delete |
| `skill_id` | `bigint(20) unsigned` | No | — | Primary key with `service_request_id`; foreign key, restrict on delete |

### job_bookmarks

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `user_id` | `bigint(20) unsigned` | No | — | Primary key with `service_request_id`; foreign key, cascade on delete |
| `service_request_id` | `bigint(20) unsigned` | No | — | Primary key with `user_id`; foreign key, cascade on delete |

### notifications

Laravel's standard table. The only type is `job_expired`; its `data` holds `service_request_id` and `title`, and its id comes from the job and its start time, so each expiry is stored once.

| Column | SQL type | Nullable | Default | Key or attribute |
| --- | --- | --- | --- | --- |
| `id` | `char(36)` | No | — | Primary key (UUID) |
| `type` | `varchar(255)` | No | — | — |
| `notifiable_type` | `varchar(255)` | No | — | Indexed with `notifiable_id` |
| `notifiable_id` | `bigint(20) unsigned` | No | — | The `users.id` that receives it; no foreign key |
| `data` | `text` (JSON) | No | — | — |
| `read_at` | `timestamp` | Yes | `NULL` | — |
| `created_at` | `timestamp` | Yes | `NULL` | When the job expired, in UTC |
| `updated_at` | `timestamp` | Yes | `NULL` | — |

Schema definitions are in [the Laravel migrations](database/migrations). Account casts and access rules are in [the User model](app/Models/User.php). Setup fields and schedule options are defined in [AccountSetup](app/Support/AccountSetup.php).
