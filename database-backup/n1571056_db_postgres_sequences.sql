-- Set sequence values to the max id so nextval() continues correctly
BEGIN;

SELECT setval(pg_get_serial_sequence('public.attachments','id'), (SELECT COALESCE(MAX(id), 1) FROM attachments));
SELECT setval(pg_get_serial_sequence('public.failed_jobs','id'), (SELECT COALESCE(MAX(id), 1) FROM failed_jobs));
SELECT setval(pg_get_serial_sequence('public.migrations','id'), (SELECT COALESCE(MAX(id), 1) FROM migrations));
SELECT setval(pg_get_serial_sequence('public.pengaduans','id'), (SELECT COALESCE(MAX(id), 1) FROM pengaduans));
SELECT setval(pg_get_serial_sequence('public.personal_access_tokens','id'), (SELECT COALESCE(MAX(id), 1) FROM personal_access_tokens));
SELECT setval(pg_get_serial_sequence('public.roles','id'), (SELECT COALESCE(MAX(id), 1) FROM roles));
SELECT setval(pg_get_serial_sequence('public.statuses','id'), (SELECT COALESCE(MAX(id), 1) FROM statuses));
SELECT setval(pg_get_serial_sequence('public.tickets','id'), (SELECT COALESCE(MAX(id), 1) FROM tickets));
SELECT setval(pg_get_serial_sequence('public.ticket_attachments','id'), (SELECT COALESCE(MAX(id), 1) FROM ticket_attachments));
SELECT setval(pg_get_serial_sequence('public.users','id'), (SELECT COALESCE(MAX(id), 1) FROM users));

COMMIT;
