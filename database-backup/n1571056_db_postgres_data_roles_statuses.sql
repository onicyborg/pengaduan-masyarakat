BEGIN;

-- roles
INSERT INTO roles (id, name, created_at, updated_at) VALUES
(1, 'admin', NULL, NULL),
(2, 'user', NULL, NULL),
(3, 'petugas', NULL, NULL)
ON CONFLICT (id) DO NOTHING;

-- statuses
INSERT INTO statuses (id, name, created_at, updated_at) VALUES
(1, 'baru', '2025-08-05 01:53:12', '2025-08-05 01:53:12'),
(2, 'diproses', '2025-08-05 01:53:12', '2025-08-05 01:53:12'),
(3, 'selesai', '2025-08-05 01:53:12', '2025-08-05 01:53:12'),
(4, 'ditolak', '2025-08-05 01:53:12', '2025-08-05 01:53:12')
ON CONFLICT (id) DO NOTHING;

COMMIT;
