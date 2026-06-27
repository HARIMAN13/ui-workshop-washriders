CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "users"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "email_verified_at" datetime,
  "password" varchar not null,
  "role" varchar check("role" in('admin', 'mitra', 'kurir', 'customer')) not null default 'customer',
  "mitra_id" integer,
  "phone" varchar,
  "address" text,
  "latitude" numeric,
  "longitude" numeric,
  "points" integer not null default '0',
  "wallet_balance" integer not null default '0',
  "member_code" varchar,
  "pelanggaran_berat_count" integer not null default '0',
  "is_active" tinyint(1) not null default '1',
  "remember_token" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "status_approval" varchar check("status_approval" in('pending', 'approved', 'rejected')) not null default 'approved',
  "ktp_photo" varchar,
  "sim_photo" varchar,
  "stand_photo" varchar,
  "is_working" tinyint(1) not null default '0',
  foreign key("mitra_id") references "users"("id") on delete set null
);
CREATE UNIQUE INDEX "users_email_unique" on "users"("email");
CREATE UNIQUE INDEX "users_member_code_unique" on "users"("member_code");
CREATE TABLE IF NOT EXISTS "password_reset_tokens"(
  "email" varchar not null,
  "token" varchar not null,
  "created_at" datetime,
  primary key("email")
);
CREATE TABLE IF NOT EXISTS "sessions"(
  "id" varchar not null,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text not null,
  "last_activity" integer not null,
  primary key("id")
);
CREATE INDEX "sessions_user_id_index" on "sessions"("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
CREATE TABLE IF NOT EXISTS "cache"(
  "key" varchar not null,
  "value" text not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE INDEX "cache_expiration_index" on "cache"("expiration");
CREATE TABLE IF NOT EXISTS "cache_locks"(
  "key" varchar not null,
  "owner" varchar not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE INDEX "cache_locks_expiration_index" on "cache_locks"("expiration");
CREATE TABLE IF NOT EXISTS "jobs"(
  "id" integer primary key autoincrement not null,
  "queue" varchar not null,
  "payload" text not null,
  "attempts" integer not null,
  "reserved_at" integer,
  "available_at" integer not null,
  "created_at" integer not null
);
CREATE INDEX "jobs_queue_index" on "jobs"("queue");
CREATE TABLE IF NOT EXISTS "job_batches"(
  "id" varchar not null,
  "name" varchar not null,
  "total_jobs" integer not null,
  "pending_jobs" integer not null,
  "failed_jobs" integer not null,
  "failed_job_ids" text not null,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer not null,
  "finished_at" integer,
  primary key("id")
);
CREATE TABLE IF NOT EXISTS "failed_jobs"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "connection" varchar not null,
  "queue" varchar not null,
  "payload" text not null,
  "exception" text not null,
  "failed_at" datetime not null default CURRENT_TIMESTAMP
);
CREATE INDEX "failed_jobs_connection_queue_failed_at_index" on "failed_jobs"(
  "connection",
  "queue",
  "failed_at"
);
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs"("uuid");
CREATE TABLE IF NOT EXISTS "orders"(
  "id" integer primary key autoincrement not null,
  "customer_id" integer not null,
  "kurir_id" integer,
  "mitra_id" integer not null,
  "status_pesanan" varchar check("status_pesanan" in('mencari kurir', 'menunggu konfirmasi', 'menunggu penugasan', 'otw jemput', 'tiba di lokasi jemput', 'menunggu pembayaran', 'otw mitra', 'tiba di mitra', 'sedang dicuci', 'sedang dilipat', 'siap dikirim', 'otw antar', 'selesai', 'dibatalkan')) not null default 'mencari kurir',
  "tipe_order" varchar check("tipe_order" in('online', 'offline')) not null default 'online',
  "metode_pengambilan" varchar check("metode_pengambilan" in('diantar kurir', 'diambil sendiri')),
  "berat_cucian" numeric,
  "subtotal_laundry" integer,
  "biaya_ongkir" integer not null default '0',
  "diskon_voucher" integer not null default '0',
  "denda" integer not null default '0',
  "total_harga" integer,
  "status_pembayaran" varchar check("status_pembayaran" in('belum lunas', 'lunas')) not null default 'belum lunas',
  "metode_pembayaran" varchar check("metode_pembayaran" in('cod', 'ewallet', 'qris', 'va_bca', 'va_mandiri')),
  "latitude" numeric,
  "longitude" numeric,
  "jarak_km" numeric,
  "catatan" text,
  "alasan_batal" varchar,
  "kurir_accepted_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  "weight_actual" numeric,
  "commission_amount" numeric,
  foreign key("customer_id") references "users"("id") on delete cascade,
  foreign key("kurir_id") references "users"("id") on delete set null,
  foreign key("mitra_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "order_items"(
  "id" integer primary key autoincrement not null,
  "order_id" integer not null,
  "kategori" varchar check("kategori" in('pakaian', 'setrika', 'bedcover', 'dry_clean', 'sepatu', 'helm')) not null,
  "qty" integer not null default '1',
  "harga_satuan" integer not null default '0',
  "subtotal" integer not null default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("order_id") references "orders"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "vouchers"(
  "id" integer primary key autoincrement not null,
  "kode" varchar not null,
  "nama" varchar not null,
  "tipe" varchar check("tipe" in('diskon_rupiah', 'cuci_gratis')) not null,
  "nilai" integer not null,
  "biaya_poin" integer not null default '0',
  "kuota" integer,
  "terpakai" integer not null default '0',
  "berlaku_hingga" date not null,
  "is_active" tinyint(1) not null default '1',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "vouchers_kode_unique" on "vouchers"("kode");
CREATE TABLE IF NOT EXISTS "user_vouchers"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "voucher_id" integer not null,
  "is_used" tinyint(1) not null default '0',
  "redeemed_at" datetime,
  "expired_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("voucher_id") references "vouchers"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "ratings"(
  "id" integer primary key autoincrement not null,
  "order_id" integer not null,
  "customer_id" integer not null,
  "target_id" integer not null,
  "target_role" varchar check("target_role" in('kurir', 'mitra')) not null,
  "bintang" integer not null,
  "ulasan" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("order_id") references "orders"("id") on delete cascade,
  foreign key("customer_id") references "users"("id") on delete cascade,
  foreign key("target_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "chats"(
  "id" integer primary key autoincrement not null,
  "order_id" integer,
  "sender_id" integer not null,
  "receiver_id" integer not null,
  "pesan" text not null,
  "is_read" tinyint(1) not null default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("order_id") references "orders"("id") on delete cascade,
  foreign key("sender_id") references "users"("id") on delete cascade,
  foreign key("receiver_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "withdrawals"(
  "id" integer primary key autoincrement not null,
  "mitra_id" integer not null,
  "jumlah" integer not null,
  "status" varchar check("status" in('pending', 'diproses', 'selesai', 'ditolak')) not null default 'pending',
  "catatan_admin" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("mitra_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "articles"(
  "id" integer primary key autoincrement not null,
  "title" varchar not null,
  "slug" varchar not null,
  "image" varchar,
  "content" text not null,
  "status" varchar check("status" in('draft', 'published')) not null default 'draft',
  "admin_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("admin_id") references "users"("id") on delete cascade
);
CREATE UNIQUE INDEX "articles_slug_unique" on "articles"("slug");

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'0001_01_02_000001_create_orders_table',1);
INSERT INTO migrations VALUES(5,'0001_01_02_000002_create_order_items_table',1);
INSERT INTO migrations VALUES(6,'0001_01_02_000003_create_vouchers_table',1);
INSERT INTO migrations VALUES(7,'0001_01_02_000004_create_user_vouchers_table',1);
INSERT INTO migrations VALUES(8,'0001_01_02_000005_create_ratings_table',1);
INSERT INTO migrations VALUES(9,'0001_01_02_000006_create_chats_table',1);
INSERT INTO migrations VALUES(10,'0001_01_02_000007_create_withdrawals_table',1);
INSERT INTO migrations VALUES(11,'0001_01_02_000008_create_articles_table',1);
INSERT INTO migrations VALUES(12,'2026_06_05_162010_add_registration_fields_to_users_table',1);
INSERT INTO migrations VALUES(13,'2026_06_16_174922_add_core_fields_to_users_and_orders_table',1);
