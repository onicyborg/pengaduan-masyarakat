BEGIN;

INSERT INTO pengaduans (id, user_id, subject, body, status_id, rating, comment, created_at, updated_at) VALUES
(6, 7, 'Odit ullamco ex ad d', 'Officia voluptatem', 3, NULL, NULL, '2025-08-05 20:13:07', '2025-08-24 07:38:47'),
(7, 7, 'Sunt ut perspiciatis', 'Incidunt amet vita', 3, 5, 'asdasdasdasd', '2025-08-05 20:14:07', '2025-08-07 00:41:27'),
(9, 7, 'asd', 'asd', 1, NULL, NULL, '2025-08-05 20:24:26', '2025-08-05 20:24:26'),
(10, 7, 'asd', 'asd', 1, NULL, NULL, '2025-08-05 20:24:47', '2025-08-05 20:24:47'),
(11, 8, 'asd', 'asd', 2, NULL, NULL, '2025-08-05 21:11:18', '2025-08-05 21:13:34'),
(12, 8, 'asd', 'asd', 2, NULL, NULL, '2025-08-05 21:58:32', '2025-08-06 22:24:13'),
(13, 9, 'Dana tidak disalurkan dengan baik', 'Berdasarkan pengamatan dan informasi yang saya saksikan terdapat beberapa hal yang menjadi keprihatinan masyarakat tentang dana desa. papan informasi atau sosialisasi terbuka mengenai jumlah dana desa yang diterima dan rincian penggunaannya. Masyarakat tidak mengetahui proyek apa saja yang dibiayai oleh dana tersebut.\r\n\r\nMohon bisa untuk ditindaklanjuti', 2, NULL, NULL, '2025-08-06 20:08:56', '2025-08-06 20:15:01'),
(14, 14, 'Kades', 'Kades sering tidak masuk kekantor', 3, NULL, NULL, '2025-08-06 22:56:27', '2025-08-06 23:04:11'),
(15, 14, 'Dana bansos', 'Tidak tepat sasaran', 2, NULL, NULL, '2025-08-06 23:09:55', '2025-08-06 23:15:35'),
(16, 14, 'Dana bansos', 'Tidak tepat sasaran', 3, NULL, NULL, '2025-08-06 23:09:57', '2025-08-07 16:00:09'),
(17, 7, 'test time', 'test time', 1, NULL, NULL, '2025-08-07 00:44:24', '2025-08-07 00:44:24'),
(18, 7, 'test time', 'test time', 3, 5, 'Terima kasih bantuannya, saya merasa puas atas layanan ini', '2025-08-07 07:44:54', '2025-08-07 08:28:33'),
(19, 14, 'Desa', 'Perangkat desa kurang ramah', 3, 5, 'Good', '2025-08-07 08:27:24', '2025-08-07 08:30:35'),
(20, 17, 'Kades', 'Kades berulah', 3, 5, NULL, '2025-08-08 08:02:18', '2025-08-08 08:10:10'),
(21, 18, 'Perangkat desa', 'Sering tidak masuk kekantor', 3, NULL, NULL, '2025-08-08 08:22:14', '2025-08-08 08:28:15'),
(22, 19, 'Dana tidak disalurkan dengan baik', 'Mohon dong', 1, NULL, NULL, '2025-08-08 08:27:55', '2025-08-08 08:27:55'),
(23, 14, 'kades jarang masuk', 'bskjsihid', 3, NULL, NULL, '2025-08-16 11:58:58', '2025-08-16 12:10:14'),
(24, 19, 'Kades sering tidak ada di tempat', 'Mohon ditindaklanjuti dan disikapi kades yang sering tidak ada di desa ABC kelurahan XYZ. kades sering tidak hadir dan menyusahkan masyarakat karena proses administrasi seringkali terhambat', 1, NULL, NULL, '2025-09-13 04:18:19', '2025-09-13 04:18:19')
ON CONFLICT (id) DO NOTHING;

COMMIT;
