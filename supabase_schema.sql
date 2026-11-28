-- KantinGO Database Schema for Supabase (PostgreSQL)
-- Jalankan seluruh file ini di Supabase SQL Editor

-- 1. Users table
CREATE TABLE IF NOT EXISTS "users" (
  "id" BIGSERIAL PRIMARY KEY,
  "name" VARCHAR(255) NOT NULL,
  "nis" VARCHAR(255) UNIQUE,
  "class_name" VARCHAR(255),
  "role" VARCHAR(10) NOT NULL DEFAULT 'student' CHECK (role IN ('student','staff','admin')),
  "email" VARCHAR(255) UNIQUE NOT NULL,
  "email_verified_at" TIMESTAMP,
  "password" VARCHAR(255) NOT NULL,
  "remember_token" VARCHAR(100),
  "created_at" TIMESTAMP,
  "updated_at" TIMESTAMP
);

-- 2. Password reset tokens
CREATE TABLE IF NOT EXISTS "password_reset_tokens" (
  "email" VARCHAR(255) PRIMARY KEY,
  "token" VARCHAR(255) NOT NULL,
  "created_at" TIMESTAMP
);

-- 3. Sessions
CREATE TABLE IF NOT EXISTS "sessions" (
  "id" VARCHAR(255) PRIMARY KEY,
  "user_id" BIGINT REFERENCES users(id) ON DELETE SET NULL,
  "ip_address" VARCHAR(45),
  "user_agent" TEXT,
  "payload" TEXT NOT NULL,
  "last_activity" INTEGER NOT NULL
);
CREATE INDEX IF NOT EXISTS sessions_user_id_index ON sessions(user_id);
CREATE INDEX IF NOT EXISTS sessions_last_activity_index ON sessions(last_activity);

-- 4. Cache
CREATE TABLE IF NOT EXISTS "cache" (
  "key" VARCHAR(255) PRIMARY KEY,
  "value" TEXT NOT NULL,
  "expiration" INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS "cache_locks" (
  "key" VARCHAR(255) PRIMARY KEY,
  "owner" VARCHAR(255) NOT NULL,
  "expiration" INTEGER NOT NULL
);

-- 5. Jobs
CREATE TABLE IF NOT EXISTS "jobs" (
  "id" BIGSERIAL PRIMARY KEY,
  "queue" VARCHAR(255) NOT NULL,
  "payload" TEXT NOT NULL,
  "attempts" SMALLINT NOT NULL,
  "reserved_at" INTEGER,
  "available_at" INTEGER NOT NULL,
  "created_at" INTEGER NOT NULL
);
CREATE INDEX IF NOT EXISTS jobs_queue_index ON jobs(queue);

CREATE TABLE IF NOT EXISTS "job_batches" (
  "id" VARCHAR(255) PRIMARY KEY,
  "name" VARCHAR(255) NOT NULL,
  "total_jobs" INTEGER NOT NULL,
  "pending_jobs" INTEGER NOT NULL,
  "failed_jobs" INTEGER NOT NULL,
  "failed_job_ids" TEXT NOT NULL,
  "options" TEXT,
  "cancelled_at" INTEGER,
  "created_at" INTEGER NOT NULL,
  "finished_at" INTEGER
);

CREATE TABLE IF NOT EXISTS "failed_jobs" (
  "id" BIGSERIAL PRIMARY KEY,
  "uuid" VARCHAR(255) UNIQUE NOT NULL,
  "connection" TEXT NOT NULL,
  "queue" TEXT NOT NULL,
  "payload" TEXT NOT NULL,
  "exception" TEXT NOT NULL,
  "failed_at" TIMESTAMP NOT NULL DEFAULT NOW()
);

-- 6. Categories
CREATE TABLE IF NOT EXISTS "categories" (
  "id" BIGSERIAL PRIMARY KEY,
  "name" VARCHAR(255) NOT NULL,
  "slug" VARCHAR(255) UNIQUE NOT NULL,
  "created_at" TIMESTAMP,
  "updated_at" TIMESTAMP
);

-- 7. Products
CREATE TABLE IF NOT EXISTS "products" (
  "id" BIGSERIAL PRIMARY KEY,
  "category_id" BIGINT NOT NULL REFERENCES categories(id) ON DELETE CASCADE,
  "name" VARCHAR(255) NOT NULL,
  "description" TEXT,
  "price" INTEGER NOT NULL,
  "stock" INTEGER NOT NULL DEFAULT 0,
  "sold_count" INTEGER NOT NULL DEFAULT 0,
  "image_path" VARCHAR(255),
  "is_available" BOOLEAN NOT NULL DEFAULT TRUE,
  "created_at" TIMESTAMP,
  "updated_at" TIMESTAMP
);

-- 8. Store settings
CREATE TABLE IF NOT EXISTS "store_settings" (
  "id" BIGSERIAL PRIMARY KEY,
  "is_open" BOOLEAN NOT NULL DEFAULT TRUE,
  "opening_time" VARCHAR(255) NOT NULL DEFAULT '07:00',
  "closing_time" VARCHAR(255) NOT NULL DEFAULT '15:30',
  "store_name" VARCHAR(255) NOT NULL DEFAULT 'KantinGO',
  "store_description" TEXT,
  "created_at" TIMESTAMP,
  "updated_at" TIMESTAMP
);

-- 9. Carts
CREATE TABLE IF NOT EXISTS "carts" (
  "id" BIGSERIAL PRIMARY KEY,
  "user_id" BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  "created_at" TIMESTAMP,
  "updated_at" TIMESTAMP
);

CREATE TABLE IF NOT EXISTS "cart_items" (
  "id" BIGSERIAL PRIMARY KEY,
  "cart_id" BIGINT NOT NULL REFERENCES carts(id) ON DELETE CASCADE,
  "product_id" BIGINT NOT NULL REFERENCES products(id) ON DELETE CASCADE,
  "quantity" INTEGER NOT NULL DEFAULT 1,
  "created_at" TIMESTAMP,
  "updated_at" TIMESTAMP,
  UNIQUE("cart_id", "product_id")
);

-- 10. Orders
CREATE TABLE IF NOT EXISTS "orders" (
  "id" BIGSERIAL PRIMARY KEY,
  "user_id" BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  "order_number" VARCHAR(255) UNIQUE NOT NULL,
  "status" VARCHAR(30) NOT NULL DEFAULT 'awaiting_confirmation'
    CHECK (status IN ('awaiting_confirmation','accepted','preparing','ready_for_delivery','delivering','ready_for_pickup','completed','rejected')),
  "fulfillment_method" VARCHAR(10) NOT NULL DEFAULT 'pickup'
    CHECK (fulfillment_method IN ('pickup','delivery')),
  "location_block" VARCHAR(255),
  "location_room" VARCHAR(255),
  "total" INTEGER NOT NULL,
  "payment_method" VARCHAR(10) NOT NULL DEFAULT 'cash'
    CHECK (payment_method IN ('cash','qris')),
  "payment_status" VARCHAR(25) NOT NULL DEFAULT 'unpaid'
    CHECK (payment_status IN ('unpaid','awaiting_verification','paid')),
  "notes" VARCHAR(255),
  "created_at" TIMESTAMP,
  "updated_at" TIMESTAMP
);

CREATE TABLE IF NOT EXISTS "order_items" (
  "id" BIGSERIAL PRIMARY KEY,
  "order_id" BIGINT NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  "product_id" BIGINT NOT NULL REFERENCES products(id) ON DELETE RESTRICT,
  "product_name" VARCHAR(255) NOT NULL,
  "price" INTEGER NOT NULL,
  "quantity" INTEGER NOT NULL,
  "created_at" TIMESTAMP,
  "updated_at" TIMESTAMP
);

-- 11. Migrations tracking table (Laravel)
CREATE TABLE IF NOT EXISTS "migrations" (
  "id" SERIAL PRIMARY KEY,
  "migration" VARCHAR(255) NOT NULL,
  "batch" INTEGER NOT NULL
);

-- =============================================
-- SEED DATA
-- =============================================

-- Store settings
INSERT INTO store_settings (is_open, opening_time, closing_time, store_name, created_at, updated_at)
VALUES (TRUE, '07:00', '15:30', 'KantinGO', NOW(), NOW())
ON CONFLICT DO NOTHING;

-- Categories
INSERT INTO categories (name, slug, created_at, updated_at) VALUES
  ('Makanan', 'makanan', NOW(), NOW()),
  ('Minuman', 'minuman', NOW(), NOW()),
  ('Snack',   'snack',   NOW(), NOW())
ON CONFLICT (slug) DO NOTHING;

-- Products
INSERT INTO products (category_id, name, description, price, stock, sold_count, is_available, created_at, updated_at)
SELECT c.id, p.name, p.description, p.price, p.stock, p.sold_count, TRUE, NOW(), NOW()
FROM (VALUES
  ('makanan', 'Nasi Goreng Spesial',  'Nasi goreng dengan telur dan ayam suwir.',   12000, 20, 42),
  ('makanan', 'Mie Ayam Bakso',       'Mie kenyal dengan topping ayam dan bakso.',   11000, 15, 35),
  ('makanan', 'Nasi Kuning',          'Nasi kuning lengkap dengan lauk pauk.',       10000, 10, 28),
  ('makanan', 'Pecel Lele',           'Lele goreng crispy dengan sambal lalapan.',   13000,  8, 19),
  ('minuman', 'Es Teh Manis',         'Teh manis segar dengan es batu.',              3000, 50, 80),
  ('minuman', 'Es Jeruk',             'Jeruk segar diperas langsung.',                5000, 30, 55),
  ('minuman', 'Air Mineral',          'Air mineral botol 600ml.',                     3000,100, 90),
  ('minuman', 'Jus Alpukat',          'Jus alpukat segar dengan susu kental manis.',  8000, 20, 22),
  ('snack',   'Gorengan Mix',         'Tempe, tahu, bakwan campur.',                  2000, 40, 70),
  ('snack',   'Risoles Mayo',         'Risoles isi mayo sayuran.',                    3000, 25, 45),
  ('snack',   'Martabak Mini',        'Martabak telur ukuran mini.',                  4000, 20, 30)
) AS p(slug, name, description, price, stock, sold_count)
JOIN categories c ON c.slug = p.slug
ON CONFLICT DO NOTHING;

-- Mark all migrations as run
INSERT INTO migrations (migration, batch) VALUES
  ('0001_01_01_000000_create_users_table', 1),
  ('0001_01_01_000001_create_cache_table', 1),
  ('0001_01_01_000002_create_jobs_table', 1),
  ('2024_01_01_000010_add_role_nis_class_to_users_table', 1),
  ('2024_01_01_000011_create_categories_table', 1),
  ('2024_01_01_000012_create_products_table', 1),
  ('2024_01_01_000013_create_store_settings_table', 1),
  ('2024_01_01_000014_create_carts_table', 1),
  ('2024_01_01_000015_create_orders_table', 1)
ON CONFLICT DO NOTHING;

-- Users (password = "password")
INSERT INTO users (name, nis, class_name, role, email, password, created_at, updated_at) VALUES
  ('Admin KantinGO', 'ADM001', NULL,       'admin',   'admin@kantingo.id',  '$2y$12$vigF3MvwARcTn6Sc2yJPnOp6XDqR2AtumXLabz7rzaY6EHBIuVH16', NOW(), NOW()),
  ('Staff Kantin',   'STF001', NULL,       'staff',   'staff@kantingo.id',  '$2y$12$vigF3MvwARcTn6Sc2yJPnOp6XDqR2AtumXLabz7rzaY6EHBIuVH16', NOW(), NOW()),
  ('Budi Santoso',   '12345',  'XI TKJ 2', 'student', 'siswa@kantingo.id',  '$2y$12$vigF3MvwARcTn6Sc2yJPnOp6XDqR2AtumXLabz7rzaY6EHBIuVH16', NOW(), NOW())
ON CONFLICT (email) DO NOTHING;
