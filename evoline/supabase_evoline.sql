-- Evoline Event Supplies — Supabase Schema (Jalankan di Supabase SQL Editor)
-- Aman dijalankan berulang (IF NOT EXISTS)

CREATE TABLE IF NOT EXISTS evoline_pricelist (
  id TEXT PRIMARY KEY,
  category TEXT NOT NULL,
  name TEXT NOT NULL,
  unit_label TEXT NOT NULL DEFAULT 'hari',
  description TEXT,
  price BIGINT NOT NULL DEFAULT 0,
  hpp BIGINT NOT NULL DEFAULT 0,
  stock_total INTEGER NOT NULL DEFAULT 1,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS evoline_bookings (
  id TEXT PRIMARY KEY,
  event_date DATE NOT NULL,
  client_name TEXT NOT NULL,
  client_phone TEXT NOT NULL,
  venue_type TEXT NOT NULL DEFAULT 'Indoor',
  address TEXT NOT NULL,
  load_in_time TEXT,
  smoke_detector_ready BOOLEAN NOT NULL DEFAULT FALSE,
  items JSONB NOT NULL DEFAULT '[]'::jsonb,
  discount_type TEXT NOT NULL DEFAULT 'nominal',
  discount_val BIGINT NOT NULL DEFAULT 0,
  transport_fee BIGINT NOT NULL DEFAULT 0,
  cleaning_fee BOOLEAN NOT NULL DEFAULT FALSE,
  security_deposit BOOLEAN NOT NULL DEFAULT FALSE,
  hpp BIGINT NOT NULL DEFAULT 0,
  total_amount BIGINT NOT NULL DEFAULT 0,
  status TEXT NOT NULL DEFAULT 'Draft',
  notes TEXT,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS evoline_inventory (
  id TEXT PRIMARY KEY,
  kind TEXT NOT NULL, -- 'asset' | 'co2_tank' | 'consumable'
  name TEXT NOT NULL,
  meta JSONB NOT NULL DEFAULT '{}'::jsonb,
  updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- Enable Row Level Security (RLS) & Grant akses untuk role anon/authenticated
GRANT USAGE ON SCHEMA public TO anon, authenticated;
GRANT ALL ON TABLE public.evoline_pricelist TO anon, authenticated;
GRANT ALL ON TABLE public.evoline_bookings TO anon, authenticated;
GRANT ALL ON TABLE public.evoline_inventory TO anon, authenticated;

ALTER TABLE evoline_pricelist ENABLE ROW LEVEL SECURITY;
ALTER TABLE evoline_bookings ENABLE ROW LEVEL SECURITY;
ALTER TABLE evoline_inventory ENABLE ROW LEVEL SECURITY;

DO $$
BEGIN
  IF NOT EXISTS (SELECT 1 FROM pg_policies WHERE tablename = 'evoline_pricelist' AND policyname = 'evoline_pricelist_all') THEN
    CREATE POLICY evoline_pricelist_all ON evoline_pricelist FOR ALL USING (true) WITH CHECK (true);
  END IF;
  IF NOT EXISTS (SELECT 1 FROM pg_policies WHERE tablename = 'evoline_bookings' AND policyname = 'evoline_bookings_all') THEN
    CREATE POLICY evoline_bookings_all ON evoline_bookings FOR ALL USING (true) WITH CHECK (true);
  END IF;
  IF NOT EXISTS (SELECT 1 FROM pg_policies WHERE tablename = 'evoline_inventory' AND policyname = 'evoline_inventory_all') THEN
    CREATE POLICY evoline_inventory_all ON evoline_inventory FOR ALL USING (true) WITH CHECK (true);
  END IF;
END $$;
