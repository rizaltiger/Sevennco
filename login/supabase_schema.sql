-- Unified Supabase Schema for Great Team Center (sevenco.pro/login) & Content Creator KPI
-- Jalankan script ini di Supabase SQL Editor: https://supabase.com/dashboard/project/jsjdhkkjwnspxppgcakh/sql/new

-- ============================================================
-- 1. PORTAL LOGIN & MANAJEMEN USER (sevenco_users)
-- ============================================================
create table if not exists public.sevenco_users (
  email text primary key,
  password text not null,
  name text not null,
  divisi text not null default 'Marketing',
  role text not null default 'team', -- 'management' atau 'team'
  created_at timestamptz default now()
);

alter table public.sevenco_users enable row level security;
drop policy if exists "Allow all access to sevenco_users" on public.sevenco_users;
create policy "Allow all access to sevenco_users"
  on public.sevenco_users for all using (true) with check (true);

insert into public.sevenco_users (email, password, name, divisi, role) values
  ('team@sevenco.pro', 'password123', 'Karyawan', 'Marketing', 'team'),
  ('rizaltiger@sevenco.pro', 'rizal31', 'Rizal Tiger', 'Manajemen', 'management'),
  ('dona@sevenco.pro', 'password321', 'Dona Sephvira', 'Staff Administrasi', 'team'),
  ('ubai@sevenco.pro', 'password321', 'Ubaidilah', 'Marketing', 'team'),
  ('eeng@sevenco.pro', 'Wonogiri_321', 'Eeng', 'Manajemen', 'management'),
  ('salsa@sevenco.pro', 'password321', 'Caca', 'Marketing', 'team'),
  ('reza@sevenco.pro', 'Wonogiri_321', 'Reza', 'Manajemen', 'management'),
  ('tiara@sevenco.pro', 'Wonogiri_321', 'Tiara', 'Manajemen', 'management'),
  ('fahreza@sevenco.pro', 'password321', 'Fahreza', 'Affiliate', 'team'),
  ('ridho@sevenco.pro', 'password321', 'Ridho', 'Affiliate', 'team'),
  ('gabriela@sevenco.pro', 'password321', 'Gabriela', 'Affiliate', 'team'),
  ('sabrina@sevenco.pro', 'password321', 'Sabrina', 'Affiliate', 'team'),
  ('staffadmin@sevenco.pro', 'password123', 'Staff admin', 'Staff Administrasi', 'team')
on conflict (email) do nothing;

-- ============================================================
-- 2. KINERJA HARIAN & PRESENSI (sevenco_db)
-- ============================================================
create table if not exists public.sevenco_db (
  key text primary key,
  value jsonb not null default '{}'::jsonb,
  updated_at timestamptz default now()
);

alter table public.sevenco_db enable row level security;
drop policy if exists "Allow all access to sevenco_db" on public.sevenco_db;
create policy "Allow all access to sevenco_db"
  on public.sevenco_db for all using (true) with check (true);

insert into public.sevenco_db (key, value) values
  ('KINERJA_DATA', '[]'::jsonb),
  ('KINERJA_PRESENCE', '{}'::jsonb)
on conflict (key) do nothing;

-- ============================================================
-- 3. CONTENT CREATOR KPI & DAILY TRACKING
-- ============================================================
create table if not exists public.creator_contents (
  id text primary key,
  url text not null,
  title text not null,
  publish_date text not null,
  channel text not null,
  pillar text not null,
  hook_type text not null,
  format text not null,
  views bigint not null default 0,
  likes bigint not null default 0,
  comments bigint not null default 0,
  shares bigint not null default 0,
  saves bigint not null default 0,
  leads integer not null default 0,
  is_closing boolean not null default false,
  revenue_value bigint not null default 0,
  updated_at timestamptz default now()
);

create table if not exists public.creator_pipeline (
  id text primary key,
  title text not null,
  channel text not null,
  pillar text not null,
  deadline text not null,
  status text not null,
  notes text,
  updated_at timestamptz default now()
);

create table if not exists public.creator_roi_settings (
  id text primary key default 'default',
  base_salary bigint not null default 4500000,
  bonus_per_closing bigint not null default 250000,
  monthly_target integer not null default 40,
  updated_at timestamptz default now()
);

alter table public.creator_contents enable row level security;
alter table public.creator_pipeline enable row level security;
alter table public.creator_roi_settings enable row level security;

drop policy if exists "Allow all access to creator_contents" on public.creator_contents;
create policy "Allow all access to creator_contents"
  on public.creator_contents for all using (true) with check (true);

drop policy if exists "Allow all access to creator_pipeline" on public.creator_pipeline;
create policy "Allow all access to creator_pipeline"
  on public.creator_pipeline for all using (true) with check (true);

drop policy if exists "Allow all access to creator_roi_settings" on public.creator_roi_settings;
create policy "Allow all access to creator_roi_settings"
  on public.creator_roi_settings for all using (true) with check (true);

-- Grant akses schema & tabel untuk role anon dan authenticated
grant usage on schema public to anon, authenticated;
grant all on table public.sevenco_users to anon, authenticated;
grant all on table public.sevenco_db to anon, authenticated;
grant all on table public.creator_contents to anon, authenticated;
grant all on table public.creator_pipeline to anon, authenticated;
grant all on table public.creator_roi_settings to anon, authenticated;
