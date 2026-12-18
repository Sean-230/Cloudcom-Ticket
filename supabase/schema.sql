-- Run the whole file in Supabase Dashboard > SQL Editor. Safe to run again.
-- ticket_orders is publicly readable (realtime quota display), so it holds no personal data.
create table if not exists public.ticket_orders (
    id bigint generated always as identity primary key,
    order_id text not null unique,
    ticket_category text not null check (ticket_category in ('VIP','FESTIVAL_A','CAT_1','CAT_2')),
    quantity int not null check (quantity between 1 and 4),
    created_at timestamptz not null default now()
);

alter table public.ticket_orders enable row level security;
-- Browser (anon key) may only read; Laravel inserts with the service role key, which bypasses RLS.
drop policy if exists "anon read" on public.ticket_orders;
create policy "anon read" on public.ticket_orders for select to anon using (true);

do $$ begin
    alter publication supabase_realtime add table public.ticket_orders;
exception when duplicate_object then null;
end $$;

-- Full order data. RLS on with no policies: only Laravel (service role) can read or write it.
create table if not exists public.order_details (
    order_id text primary key references public.ticket_orders (order_id) on delete cascade,
    user_id uuid not null references auth.users (id),
    full_name text not null,
    email text not null,
    phone_number text not null,
    identity_number text not null,
    birth_date date not null,
    ticket_category text not null,
    quantity int not null,
    total_price bigint not null,
    created_at timestamptz not null default now()
);
alter table public.order_details enable row level security;
create index if not exists order_details_user_id_idx on public.order_details (user_id);

-- Atomic quota check plus both inserts; the per-category lock prevents overselling.
drop function if exists public.book_tickets(text, text, int, int);
create or replace function public.book_tickets(p_order_id text, p_category text, p_qty int, p_quota int, p_user_id uuid, p_details jsonb)
returns boolean language plpgsql security definer set search_path = public as $$
begin
    perform pg_advisory_xact_lock(hashtext(p_category));
    if coalesce((select sum(quantity) from ticket_orders where ticket_category = p_category), 0) + p_qty > p_quota then
        return false;
    end if;
    insert into ticket_orders (order_id, ticket_category, quantity) values (p_order_id, p_category, p_qty);
    insert into order_details (order_id, user_id, full_name, email, phone_number, identity_number, birth_date, ticket_category, quantity, total_price)
    values (p_order_id, p_user_id, p_details->>'full_name', p_details->>'email', p_details->>'phone_number',
            p_details->>'identity_number', (p_details->>'birth_date')::date, p_category, p_qty, (p_details->>'total_price')::bigint);
    return true;
end $$;
revoke execute on function public.book_tickets(text, text, int, int, uuid, jsonb) from public, anon, authenticated;

-- Make an account admin (register it first, then log in again):
-- update auth.users set raw_app_meta_data = raw_app_meta_data || '{"role":"admin"}' where email = 'you@example.com';
