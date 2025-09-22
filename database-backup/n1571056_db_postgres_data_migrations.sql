BEGIN;

INSERT INTO migrations (id, migration, batch) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2024_08_20_133803_create_roles_table', 1),
(7, '2024_08_20_133822_alter_users_table', 1),
(8, '2025_08_05_153526_create_statuses_table', 2),
(9, '2025_08_05_153527_create_pengaduans_table', 2),
(10, '2025_08_05_153527_create_tickets_table', 2),
(11, '2025_08_05_153528_create_attachments_table', 2),
(12, '2025_08_06_040131_add_comment_to_pengaduans_table', 3),
(13, '2025_08_06_042439_create_ticket_attachments_table', 4)
ON CONFLICT (id) DO NOTHING;

COMMIT;
