-- ------------------------------------------------------------
-- ArenaBook - PostgreSQL Database Schema (Supabase compatible)
-- ------------------------------------------------------------
-- All tables use snake_case naming, primary keys are serial BIGINT.
-- Passwords are stored as bcrypt hashes (generated via PHP password_hash).
-- Foreign key constraints use ON DELETE RESTRICT to preserve data integrity.
-- ------------------------------------------------------------

-- 1. users table (admin & regular users)
CREATE TABLE IF NOT EXISTS users (
    id          BIGSERIAL PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    no_hp       VARCHAR(20),
    password    VARCHAR(255) NOT NULL,
    role        VARCHAR(20) NOT NULL DEFAULT 'user', -- values: 'admin' or 'user'
    created_at  TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Jika tabel sudah ada dan belum ada kolom no_hp, jalankan:
-- ALTER TABLE users ADD COLUMN IF NOT EXISTS no_hp VARCHAR(20);

-- Trigger to update updated_at automatically
CREATE OR REPLACE FUNCTION update_timestamp()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_users_updated
BEFORE UPDATE ON users
FOR EACH ROW EXECUTE FUNCTION update_timestamp();

-- 2. arena table (places that host fields)
CREATE TABLE IF NOT EXISTS arena (
    id          BIGSERIAL PRIMARY KEY,
    nama_arena  VARCHAR(150) NOT NULL,
    alamat      TEXT NOT NULL,
    deskripsi   TEXT,
    jam_buka    TIME NOT NULL,
    jam_tutup   TIME NOT NULL,
    foto_utama  TEXT,               -- URL ke gambar utama
    created_at  TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

CREATE TRIGGER trg_arena_updated
BEFORE UPDATE ON arena
FOR EACH ROW EXECUTE FUNCTION update_timestamp();

-- 3. lapangan table (individual fields within an arena)
CREATE TABLE IF NOT EXISTS lapangan (
    id              BIGSERIAL PRIMARY KEY,
    arena_id        BIGINT NOT NULL REFERENCES arena(id) ON DELETE RESTRICT,
    nama_lapangan   VARCHAR(150) NOT NULL,
    jenis_lapangan  VARCHAR(100) NOT NULL,   -- e.g., Futsal, Badminton
    harga_per_jam   NUMERIC(12,2) NOT NULL,
    foto_lapangan   TEXT,                    -- optional image URL
    deskripsi       TEXT,
    created_at      TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

CREATE TRIGGER trg_lapangan_updated
BEFORE UPDATE ON lapangan
FOR EACH ROW EXECUTE FUNCTION update_timestamp();

-- 4. booking table (user reservations)
CREATE TABLE IF NOT EXISTS booking (
    id              BIGSERIAL PRIMARY KEY,
    user_id         BIGINT NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    lapangan_id     BIGINT NOT NULL REFERENCES lapangan(id) ON DELETE RESTRICT,
    tanggal_main    DATE NOT NULL,
    jam_mulai       TIME NOT NULL,
    durasi          INT NOT NULL CHECK (durasi > 0),
    total_harga    NUMERIC(12,2) NOT NULL,
    status          VARCHAR(20) NOT NULL DEFAULT 'Pending', -- Pending, Dibayar, Selesai, Batal
    created_at      TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

CREATE TRIGGER trg_booking_updated
BEFORE UPDATE ON booking
FOR EACH ROW EXECUTE FUNCTION update_timestamp();

-- ------------------------------------------------------------
-- Seed data (optional but useful for quick testing)
-- ------------------------------------------------------------

-- Insert an admin user (password: admin123) – replace hash with a real one in production
INSERT INTO users (nama, email, password, role)
VALUES (
    'Admin',
    'admin@example.com',
    '$2y$10$KIXbU5R5FJ6V1L/9aG1cF.u6gY6E0rj7wI5x3NqKJcQ9LzvZyRkUu',
    'admin'
) ON CONFLICT DO NOTHING;

-- Sample arenas
INSERT INTO arena (nama_arena, alamat, deskripsi, jam_buka, jam_tutup, foto_utama)
VALUES
    ('Arena Sport Center', 'Jl. Jenderal Sudirman No.1, Jakarta', 'Arena multifungsi dengan fasilitas lengkap.', '08:00', '22:00', 'https://example.com/arena.jpg'),
    ('Stadion Merdeka', 'Jl. Merdeka No.5, Bandung', 'Stadion berkapasitas besar untuk event berskala besar.', '06:00', '23:00', 'https://example.com/stadion.jpg')
ON CONFLICT DO NOTHING;

-- Sample lapangan (two per arena)
INSERT INTO lapangan (arena_id, nama_lapangan, jenis_lapangan, harga_per_jam, foto_lapangan, deskripsi)
SELECT a.id, 'Lapangan A', 'Futsal', 150000, 'https://example.com/futsal_a.jpg', 'Lapangan berumput sintetis.'
FROM arena a WHERE a.nama_arena = 'Arena Sport Center'
UNION ALL
SELECT a.id, 'Lapangan B', 'Badminton', 80000, 'https://example.com/badminton_b.jpg', 'Lapangan indoor dengan pencahayaan optimal.'
FROM arena a WHERE a.nama_arena = 'Arena Sport Center'
UNION ALL
SELECT a.id, 'Lapangan 1', 'Futsal', 180000, 'https://example.com/futsal1.jpg', 'Lapangan beraspal premium.'
FROM arena a WHERE a.nama_arena = 'Stadion Merdeka'
UNION ALL
SELECT a.id, 'Lapangan 2', 'Basket', 120000, 'https://example.com/basket2.jpg', 'Lapangan basket dengan papan skor digital.'
FROM arena a WHERE a.nama_arena = 'Stadion Merdeka'
ON CONFLICT DO NOTHING;

-- Sample user (regular)
INSERT INTO users (nama, email, password, role)
VALUES (
    'Budi Santoso',
    'budi@example.com',
    '$2y$10$CwTycUXWue0Thq9St8gTye8zQeVn1/azKQb8yGZC/1QXbBfzKXhKO',
    'user'
) ON CONFLICT DO NOTHING;

-- Sample bookings (demo)
INSERT INTO booking (user_id, lapangan_id, tanggal_main, jam_mulai, durasi, total_harga, status)
SELECT u.id, l.id, CURRENT_DATE + INTERVAL '2 days', '19:00', 2, l.harga_per_jam * 2, 'Pending'
FROM users u, lapangan l
WHERE u.email = 'budi@example.com' AND l.nama_lapangan = 'Lapangan A'
ON CONFLICT DO NOTHING;

-- ------------------------------------------------------------
-- End of ArenaBook schema
-- ------------------------------------------------------------
