BEGIN;

INSERT INTO ticket_attachments (id, ticket_id, filename, file_path, mime_type, created_at, updated_at) VALUES
(12, 38, '1754456524_IMG_7563(1).PNG', 'attachments/1754456524_IMG_7563(1).PNG', 'image/png', '2025-08-05 22:02:04', '2025-08-05 22:02:04'),
(13, 39, '1754456554_Screenshot 2024-10-25 121303.png', 'attachments/1754456554_Screenshot 2024-10-25 121303.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(14, 39, '1754456554_Screenshot 2024-10-25 122938.png', 'attachments/1754456554_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(15, 39, '1754456554_Screenshot 2024-10-25 123032.png', 'attachments/1754456554_Screenshot 2024-10-25 123032.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(16, 39, '1754456554_Screenshot 2024-10-25 124244.png', 'attachments/1754456554_Screenshot 2024-10-25 124244.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(17, 39, '1754456554_Screenshot 2024-10-25 153358.png', 'attachments/1754456554_Screenshot 2024-10-25 153358.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(18, 42, '1754536469_dana-desa-oki.jpeg', 'attachments/1754536469_dana-desa-oki.jpeg', 'image/jpeg', '2025-08-06 20:14:29', '2025-08-06 20:14:29'),
(19, 42, '1754536469_images.jpeg', 'attachments/1754536469_images.jpeg', 'image/jpeg', '2025-08-06 20:14:29', '2025-08-06 20:14:29'),
(20, 42, '1754536469_penandatanganan-pakta-integritas-pengelolaan-dana-desa_20180508_142140.jpg', 'attachments/1754536469_penandatanganan-pakta-integritas-pengelolaan-dana-desa_20180508_142140.jpg', 'image/jpeg', '2025-08-06 20:14:29', '2025-08-06 20:14:29'),
(21, 44, '1754536742_images.jpeg', 'attachments/1754536742_images.jpeg', 'image/jpeg', '2025-08-06 20:19:02', '2025-08-06 20:19:02'),
(22, 46, '1754543143_IMG_7563(1).PNG', 'attachments/1754543143_IMG_7563(1).PNG', 'image/png', '2025-08-06 22:05:43', '2025-08-06 22:05:43'),
(23, 47, '1754543192_Screenshot 2024-10-25 153613.png', 'attachments/1754543192_Screenshot 2024-10-25 153613.png', 'image/png', '2025-08-06 22:06:32', '2025-08-06 22:06:32'),
(24, 51, '1754544067_Screenshot 2024-10-25 121303.png', 'attachments/1754544067_Screenshot 2024-10-25 121303.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(25, 51, '1754544067_Screenshot 2024-10-25 122938.png', 'attachments/1754544067_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(26, 51, '1754544067_Screenshot 2024-10-25 123032.png', 'attachments/1754544067_Screenshot 2024-10-25 123032.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(27, 51, '1754544067_Screenshot 2024-10-25 124244.png', 'attachments/1754544067_Screenshot 2024-10-25 124244.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(28, 51, '1754544067_Screenshot 2024-10-25 153358.png', 'attachments/1754544067_Screenshot 2024-10-25 153358.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(29, 53, '1754544290_Screenshot 2024-10-26 103634.png', 'attachments/1754544290_Screenshot 2024-10-26 103634.png', 'image/png', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(30, 53, '1754544290_Screenshot 2024-10-26 103744.png', 'attachments/1754544290_Screenshot 2024-10-26 103744.png', 'image/png', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(31, 53, '1754544290_Screenshot 2024-10-26 122636.png', 'attachments/1754544290_Screenshot 2024-10-26 122636.png', 'image/png', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(32, 53, '1754544290_Screenshot 2024-10-26 122820.png', 'attachments/1754544290_Screenshot 2024-10-26 122820.png', 'image/png', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(33, 64, '1754547271_Kewarganegaraan_Rika Sefia Damayanti_210101070025.pdf', 'attachments/1754547271_Kewarganegaraan_Rika Sefia Damayanti_210101070025.pdf', 'application/pdf', '2025-08-06 23:14:31', '2025-08-06 23:14:31'),
(34, 69, '1754555144_images.jpeg', 'attachments/1754555144_images.jpeg', 'image/jpeg', '2025-08-07 08:25:44', '2025-08-07 08:25:44'),
(35, 82, '1754641725_LRS.png', 'attachments/1754641725_LRS.png', 'image/png', '2025-08-08 08:28:45', '2025-08-08 08:28:45')
ON CONFLICT (id) DO NOTHING;

COMMIT;
