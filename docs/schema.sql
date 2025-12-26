-- WarrantyPulse Database Schema
-- PostgreSQL 16+

-- Users table (authentication)
CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    email VARCHAR(254) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- Index for email lookups
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);

-- Messages table (contact form submissions)
CREATE TABLE IF NOT EXISTS messages (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- Index for ordering by date and filtering by read status
CREATE INDEX IF NOT EXISTS idx_messages_created_at ON messages(created_at DESC);
CREATE INDEX IF NOT EXISTS idx_messages_is_read ON messages(is_read);

-- ============================================================
-- ADMIN USER CREATION
-- ============================================================
-- To create an admin user, first generate a password hash:
--   php -r "echo password_hash('your_password', PASSWORD_DEFAULT) . PHP_EOL;"
-- 
-- Then insert the user:
--   INSERT INTO users (email, password_hash) 
--   VALUES ('admin@warrantypulse.local', 'PASTE_HASH_HERE');
-- ============================================================
