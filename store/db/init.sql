CREATE TABLE IF NOT EXISTS categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  slug TEXT UNIQUE NOT NULL,
  name TEXT NOT NULL,
  icon TEXT DEFAULT 'package',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  description TEXT,
  price INTEGER NOT NULL,
  category TEXT DEFAULT 'digital',
  stock INTEGER DEFAULT -1,
  image_url TEXT,
  file_url TEXT,
  status TEXT DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  merchant_ref TEXT UNIQUE,
  tripay_ref TEXT,
  product_id INTEGER,
  product_name TEXT,
  product_price INTEGER,
  customer_name TEXT,
  customer_email TEXT,
  customer_phone TEXT,
  notes TEXT,
  payment_method TEXT,
  amount INTEGER,
  status TEXT DEFAULT 'PENDING',
  email_sent INTEGER DEFAULT 0,
  paid_at DATETIME,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT OR IGNORE INTO categories (slug, name, icon) VALUES
('digital', 'Digital', 'laptop'),
('service', 'Service', 'sparkles'),
('physical', 'Physical', 'package');

INSERT OR IGNORE INTO products (name, description, price, category, file_url, status) VALUES
('Template Website Premium', 'Template website modern responsif, siap pakai untuk bisnis Anda. Termasuk 5 halaman + dokumentasi lengkap. Desain clean, mobile friendly, dan high conversion.', 350000, 'digital', 'https://drive.google.com/drive/folders/demo-link-template', 'active'),
('Desain Logo Profesional', 'Desain logo unik dan modern untuk brand Anda. Revisi unlimited sampai puas. File deliverable: AI, PNG, SVG, PDF. Pengerjaan 3-5 hari kerja.', 500000, 'service', 'https://drive.google.com/drive/folders/demo-link-logo-onboarding', 'active'),
('Social Media Kit', 'Paket template feed Instagram 30 desain, Stories 10 template, Highlight cover 8 set. Format Canva + PSD siap edit.', 150000, 'digital', 'https://drive.google.com/drive/folders/demo-link-canva-kit', 'active'),
('Konsultasi Branding 1 Jam', 'Sesi konsultasi 1-on-1 via Zoom untuk strategi branding bisnis Anda. Link Zoom dan form persiapan langsung dikirim ke email.', 250000, 'service', 'https://calendly.com/demo-sevenco-booking', 'active');
