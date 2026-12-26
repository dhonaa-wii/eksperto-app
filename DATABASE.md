# EKSPERTO database composition

Verified on 2026-12-16 against the local `ekspertoApp` database running MariaDB 10.4.32 through Laravel’s `mysql` connection. The schema contains **9 tables and 63 columns**. All 11 project migrations were applied.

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

## How account data fits together

Each account occupies one `users` row. `account_type` distinguishes personal, company, and institution accounts. A personal account’s active Job Seeker or Employer mode lives in `setup_answers`. Administrative access uses `is_admin`.

Laravel stores `setup_answers` as an encrypted array in a `TEXT` column. Its keys depend on account type, operating mode, and setup progress. Job Seeker data includes address, job preferences, availability, selected work schedules, skills, work experience, and résumé edits. Employer and organization data includes business details and references to verification documents. Profile photos and certificate uploads use private file storage, with paths recorded in the encrypted answers. Passwords are hashed. The organization rejection reason is encrypted.

An authenticated session’s `sessions.user_id` identifies `users.id`. A user can have multiple sessions, and guest sessions can have a null `user_id`. Password recovery associates `password_reset_tokens.email` with `users.email`. The database declares no foreign key constraints.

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

Schema definitions are in [the Laravel migrations](database/migrations). Account casts and access rules are in [the User model](app/Models/User.php). Setup fields and schedule options are defined in [AccountSetup](app/Support/AccountSetup.php).
