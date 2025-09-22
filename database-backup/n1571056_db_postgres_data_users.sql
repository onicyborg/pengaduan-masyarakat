BEGIN;

INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role_id) VALUES
(1, 'Joko Handokos', 'admin@harakirimail.com', NULL, '$2y$10$2u7bNKbXmfCOpHAj39.Lb.kC3ojSNXhwNipicq54scgCtpMBRnWgu', NULL, '2025-08-04 17:45:54', '2025-08-08 17:38:58', 1),
(7, 'Player Kawakans', 'playerkawakan@gmail.com', NULL, '$2y$10$vQxFOK7xXMPsMMG16aUVFOs925GgjOD1eV0vmcVbDS8AJkPItHrMO', NULL, '2025-08-05 16:06:01', '2025-08-06 22:14:14', 2),
(8, 'user', 'user@harakirimail.com', NULL, '$2y$10$CHfM2nlKWUDJqctsKrZf9unKoBsqRVCeJULanz5eZ3K/iWx/lQtVy', 'phQY6dexqAyY6pKryPCGZ1NlMFOMIF4R9KPaVwWCv5HNDEaYwygMgYLZwsBR', '2025-08-05 20:21:59', '2025-08-08 17:31:13', 2),
(9, 'Minerva Bean', 'andyjhoow@gmail.com', NULL, '$2y$10$v.1R9kjJzHThfOijHFpTb.lX0ELZzangBpTDmu9Q/cEjXYGyEOefq', NULL, '2025-08-06 20:06:14', '2025-08-06 20:06:14', 2),
(13, 'Tamekah Fleming', 'notanamozu@mailinator.com', NULL, '$2y$10$wtJ4wRst6swYci8CQ5NJBu88Jf6YmiglNHeIs9Y3oJKKjcI21RdxS', NULL, '2025-08-06 20:25:57', '2025-08-06 20:25:57', 1),
(14, 'Suly', 'suly@gmail.com', NULL, '$2y$10$jkyZiCYByVUtAwPcuuFNyeBRNRe7nLBZuCbbKvgf881FRNn/tK/f2', NULL, '2025-08-06 21:56:48', '2025-08-06 21:56:48', 2),
(15, 'Peter Mcconnell', 'xapoma@gmail.com', NULL, '$2y$10$qrO2o3DTbCgd1TelUjPmYuLMLJJ0M7f8RJU5H0JRRnTMAdjh/U2YW', NULL, '2025-08-07 14:46:57', '2025-08-07 14:46:57', 1),
(17, 'Fitri', 'litebesar@gmail.com', NULL, '$2y$10$qp35ccJHmn2/WU2a7ylgHuSOBNXysFCbM6Sm9wkbTt7ffqDr/mERq', NULL, '2025-08-08 08:01:10', '2025-08-08 08:01:10', 2),
(18, 'Wartini', 'wartinisekayu@gmail.com', NULL, '$2y$10$4Do8oM111OMbO9TFdVzlIO6PSiDgLsIi7JaA26ggHLXbBPS6cMj8i', NULL, '2025-08-08 08:21:39', '2025-08-08 08:21:39', 2),
(19, 'Galih andita', 'galih.anditaa@gmail.com', NULL, '$2y$10$al63HxuKjZC73JYeH6P.K.Vh.DDeqkgW2sMfVL0YbbsVbz4.pN6PG', NULL, '2025-08-08 08:27:27', '2025-08-08 08:27:27', 2),
(20, 'Daraya', 'darayastore01@gmail.com', NULL, '$2y$10$aIgAEN/gPXEegFsruwOH7.o.ZJ1e0pmXqVhywuY/UhvH6sBWZFubi', NULL, '2025-08-24 07:38:02', '2025-09-08 02:54:12', 2)
ON CONFLICT (id) DO NOTHING;

COMMIT;
