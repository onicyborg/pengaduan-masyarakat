# Import ke PostgreSQL

Urutan rekomendasi untuk melakukan import:

1. Jalankan schema:
   - `n1571056_db_pengaduan_masyarakat_postgres_schema.sql`

2. Isi data master terlebih dahulu (opsional tapi dianjurkan):
   - `n1571056_db_postgres_data_roles_statuses.sql`

3. Isi data user dan tabel lain:
   - `n1571056_db_postgres_data_users.sql`
   - `n1571056_db_postgres_data_attachments.sql`
   - `n1571056_db_postgres_data_pengaduans.sql`
   - `n1571056_db_postgres_data_tickets.sql`
   - `n1571056_db_postgres_data_ticket_attachments.sql`
   - (jika ingin): `n1571056_db_postgres_data_migrations.sql`

4. Set sequence agar id berikutnya benar:
   - `n1571056_db_postgres_sequences.sql`

## Cara menjalankan

Gunakan psql:

```bash
psql -h <host> -U <user> -d <db_name> -f n1571056_db_pengaduan_masyarakat_postgres_schema.sql
psql -h <host> -U <user> -d <db_name> -f n1571056_db_postgres_data_roles_statuses.sql
psql -h <host> -U <user> -d <db_name> -f n1571056_db_postgres_data_users.sql
psql -h <host> -U <user> -d <db_name> -f n1571056_db_postgres_data_attachments.sql
psql -h <host> -U <user> -d <db_name> -f n1571056_db_postgres_data_pengaduans.sql
psql -h <host> -U <user> -d <db_name> -f n1571056_db_postgres_data_tickets.sql
psql -h <host> -U <user> -d <db_name> -f n1571056_db_postgres_data_ticket_attachments.sql
psql -h <host> -U <user> -d <db_name> -f n1571056_db_postgres_data_migrations.sql
psql -h <host> -U <user> -d <db_name> -f n1571056_db_postgres_sequences.sql
```

Catatan:
- Dump MySQL sudah disesuaikan: backticks, ENGINE/CHARSET, AUTO_INCREMENT diganti identity PostgreSQL.
- Jika ada error UNIQUE pada import, jalankan file dengan `ON CONFLICT` yang sudah disediakan, atau hapus baris yang duplikat.
- Tabel `failed_jobs`, `personal_access_tokens`, `password_resets`, `password_reset_tokens` tidak memiliki data pada dump, jadi tidak ada file data khususnya.
