-- Run once in Supabase: SQL Editor -> New query -> paste -> Run.

create table public.registrations (
  id bigint generated always as identity primary key,
  name text not null,
  phone text not null,
  email text not null,
  ticket_type text not null,
  quantity smallint not null check (quantity between 1 and 10),
  seat text not null,
  created_at timestamptz not null default now()
);

-- Row Level Security: the public (publishable) key may add bookings and read them...
alter table public.registrations enable row level security;
create policy "website can add bookings" on public.registrations for insert to anon with check (true);
create policy "anyone can see bookings" on public.registrations for select to anon using (true);

-- ...but only the non-personal columns. Name, phone and email stay private.
revoke select on public.registrations from anon;
grant select (id, ticket_type, quantity, seat, created_at) on public.registrations to anon;
grant insert on public.registrations to anon;

-- Realtime (Week 11): broadcast new bookings to subscribed pages.
alter publication supabase_realtime add table public.registrations;
