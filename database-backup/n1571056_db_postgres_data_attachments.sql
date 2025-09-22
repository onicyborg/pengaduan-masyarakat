BEGIN;

INSERT INTO attachments (id, pengaduan_id, filename, file_path, mime_type, created_at, updated_at) VALUES
(6, 6, '1754449987_Gambar-1-Tahapan-Metode-RAD-Sumber-bitlabsid.png', 'attachments/1754449987_Gambar-1-Tahapan-Metode-RAD-Sumber-bitlabsid.png', 'image/png', '2025-08-05 20:13:07', '2025-08-05 20:13:07'),
(7, 7, '1754450047_TURNITIN AI.png', 'attachments/1754450047_TURNITIN AI.png', 'image/png', '2025-08-05 20:14:07', '2025-08-05 20:14:07'),
(8, 9, '1754450666_User Flow Sederhana.docx', 'attachments/1754450666_User Flow Sederhana.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', '2025-08-05 20:24:26', '2025-08-05 20:24:26'),
(9, 10, '1754450687_Tugas ke-2 PAI.pdf', 'attachments/1754450687_Tugas ke-2 PAI.pdf', 'application/pdf', '2025-08-05 20:24:47', '2025-08-05 20:24:47'),
(10, 11, '1754453478_Screenshot 2024-10-25 122938.png', 'attachments/1754453478_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-05 21:11:18', '2025-08-05 21:11:18'),
(11, 12, '1754456312_IMG_7563(1).PNG', 'attachments/1754456312_IMG_7563(1).PNG', 'image/png', '2025-08-05 21:58:32', '2025-08-05 21:58:32'),
(12, 13, '1754536136_IMG_7563(1).PNG', 'attachments/1754536136_IMG_7563(1).PNG', 'image/png', '2025-08-06 20:08:56', '2025-08-06 20:08:56'),
(13, 17, '1754552664_Screenshot 2024-10-25 122938.png', 'attachments/1754552664_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-07 00:44:24', '2025-08-07 00:44:24'),
(14, 18, '1754552694_Screenshot 2024-10-25 122938.png', 'attachments/1754552694_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-07 07:44:54', '2025-08-07 07:44:54'),
(15, 21, '1754641334_IMG_2280.png', 'attachments/1754641334_IMG_2280.png', 'image/png', '2025-08-08 08:22:14', '2025-08-08 08:22:14'),
(16, 22, '1754641675_Transformasi.png', 'attachments/1754641675_Transformasi.png', 'image/png', '2025-08-08 08:27:55', '2025-08-08 08:27:55'),
(17, 23, '1755345538_WhatsApp Image 2025-08-08 at 15.29.19.jpeg', 'attachments/1755345538_WhatsApp Image 2025-08-08 at 15.29.19.jpeg', 'image/jpeg', '2025-08-16 11:58:58', '2025-08-16 11:58:58')
ON CONFLICT (id) DO NOTHING;

COMMIT;
