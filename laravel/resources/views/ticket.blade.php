@php
    $tiers = [
        'VIP Lounge' => ['key' => 'vip', 'price' => 750000, 'perk' => 'Lounge privat, paling dekat panggung', 'seats' => ['VIP · Baris A', 'VIP · Baris B']],
        'Gold Zone' => ['key' => 'gold', 'price' => 450000, 'perk' => 'Kursi tengah, pandangan penuh', 'seats' => ['Gold · Blok G1', 'Gold · Blok G2']],
        'Regular Seat' => ['key' => 'reg', 'price' => 250000, 'perk' => 'Tribun samping', 'seats' => ['Tribun Timur', 'Tribun Barat']],
    ];
    $serviceFee = 25000;
    $selectedTier = old('ticket_type', 'VIP Lounge');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Midnight Echo · Pesan Tiket</title>
    @include('partials.styles')
</head>
<body>
    <header class="hero">
        <div class="rings" aria-hidden="true"></div>
        <div class="account">
            <span>Masuk sebagai {{ session('supabase.email') }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="link-button" type="submit">Keluar</button>
            </form>
        </div>
        <p class="eyebrow">Konser langsung · Main Stage</p>
        <h1 class="title">
            <span class="word">Midnight</span>
            <span class="echo"><span>Echo</span><span aria-hidden="true">Echo</span><span aria-hidden="true">Echo</span><span aria-hidden="true">Echo</span></span>
        </h1>
        <ul class="facts">
            <li><small>Venue</small><strong>Grand Arena</strong></li>
            <li><small>Pintu dibuka</small><strong>19:00</strong></li>
            <li><small>Konser mulai</small><strong>20:30</strong></li>
        </ul>
    </header>

    <main class="wrap">
        <form class="ticket" method="POST" action="{{ route('registrations.store') }}" novalidate>
            @csrf
            <div class="ticket-main">
                <h2>Pesan tiket</h2>
                <p class="lede">Isi data di bawah. E-tiket dikirim ke email kamu.</p>

                @if (session('success'))
                    <div class="notice notice-success" role="status">
                        <strong>Tiket berhasil dipesan</strong>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="notice notice-error" role="alert">
                        <strong>Pemesanan belum tersimpan</strong>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="notice notice-error" role="alert">
                        <strong>Ada {{ $errors->count() }} data yang perlu diperbaiki</strong>
                        <p>Periksa kolom yang ditandai merah di bawah.</p>
                    </div>
                @endif

                <fieldset>
                    <legend>Pilih kategori</legend>
                    <div class="tiers">
                        @foreach ($tiers as $tierName => $tier)
                            <label class="tier tier-{{ $tier['key'] }}">
                                <input type="radio" name="ticket_type" value="{{ $tierName }}"
                                       data-tier="{{ $tier['key'] }}" data-price="{{ $tier['price'] }}"
                                       @checked($selectedTier === $tierName) required>
                                <span class="tier-card">
                                    <span class="tier-name">{{ $tierName }}</span>
                                    <span class="tier-price">Rp {{ number_format($tier['price'], 0, ',', '.') }}</span>
                                    <span class="tier-perk">{{ $tier['perk'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('ticket_type') <p class="field-error">{{ $message }}</p> @enderror
                </fieldset>

                <fieldset>
                    <legend>Kursi</legend>
                    <div class="grid">
                        <div>
                            <label class="label" for="seat">Area kursi</label>
                            <select id="seat" name="seat" required @error('seat') aria-invalid="true" @enderror>
                                @foreach ($tiers as $tierName => $tier)
                                    <optgroup label="{{ $tierName }}" data-tier="{{ $tier['key'] }}">
                                        @foreach ($tier['seats'] as $seat)
                                            <option value="{{ $seat }}" @selected(old('seat') === $seat)>{{ $seat }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('seat') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="quantity">Jumlah tiket (maks. 10)</label>
                            <input id="quantity" name="quantity" type="number" inputmode="numeric" min="1" max="10"
                                   value="{{ old('quantity', 1) }}" required @error('quantity') aria-invalid="true" @enderror>
                            @error('quantity') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Data pemesan</legend>
                    <div class="grid">
                        <div class="wide">
                            <label class="label" for="name">Nama lengkap</label>
                            <input id="name" name="name" type="text" autocomplete="name" placeholder="Sesuai KTP"
                                   value="{{ old('name', session('supabase.name')) }}" required @error('name') aria-invalid="true" @enderror>
                            @error('name') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="email">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@email.com"
                                   value="{{ old('email', session('supabase.email')) }}" required @error('email') aria-invalid="true" @enderror>
                            @error('email') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="phone">Nomor HP</label>
                            <input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="08xx xxxx xxxx"
                                   value="{{ old('phone') }}" required @error('phone') aria-invalid="true" @enderror>
                            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </fieldset>

                <button class="submit" type="submit">Pesan tiket <span aria-hidden="true">→</span></button>
            </div>

            <aside class="stub" aria-label="Ringkasan tiket" aria-live="polite">
                <div class="band"></div>
                <p class="stub-tier" data-out="tier">{{ $selectedTier }}</p>
                <dl>
                    <div><dt>Atas nama</dt><dd data-out="name">{{ old('name', session('supabase.name')) ?: '—' }}</dd></div>
                    <div><dt>Area kursi</dt><dd data-out="seat">{{ old('seat') ?: '—' }}</dd></div>
                    <div><dt>Jumlah</dt><dd data-out="qty">{{ old('quantity', 1) }} tiket</dd></div>
                </dl>
                <div class="stub-cost">
                    <div><span data-out="line">Tiket</span><span data-out="subtotal">—</span></div>
                    <div><span>Biaya layanan</span><span data-out="fee">—</span></div>
                    <div class="total"><span>Total</span><span data-out="total">—</span></div>
                </div>
                <div class="barcode" aria-hidden="true">
                    <div class="barcode-bars"></div>
                    <span class="barcode-code" data-out="code">ME-0000</span>
                </div>
            </aside>
        </form>
        <p class="footnote">Harga sudah termasuk pajak. Biaya layanan Rp {{ number_format($serviceFee, 0, ',', '.') }} per tiket.</p>

        <section class="live" aria-labelledby="live-title">
            <h2 id="live-title"><span class="live-dot" aria-hidden="true"></span>Baru saja dipesan</h2>
            <ul class="live-list" id="live-list" aria-live="polite">
                <li class="live-empty">Belum ada pemesanan. Jadilah yang pertama.</li>
            </ul>
        </section>
    </main>

    <script>
        (() => {
            const form = document.querySelector('.ticket');
            const seat = form.querySelector('#seat');
            const qty = form.querySelector('#quantity');
            const nameInput = form.querySelector('#name');
            const out = (key) => form.querySelector(`[data-out="${key}"]`);
            const fee = {{ $serviceFee }};
            const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');
            const colors = { vip: 'var(--vip)', gold: 'var(--gold)', reg: 'var(--reg)' };

            const set = (key, text) => {
                const el = out(key);
                if (el.textContent === text) return;
                el.textContent = text;
                el.classList.remove('flash');
                void el.offsetWidth;
                el.classList.add('flash');
            };

            // Only offer the seat areas that belong to the chosen tier.
            const syncSeats = (tierKey) => {
                let firstVisible = null;
                seat.querySelectorAll('optgroup').forEach((group) => {
                    const match = group.dataset.tier === tierKey;
                    group.hidden = !match;
                    group.disabled = !match;
                    if (match && !firstVisible) firstVisible = group.querySelector('option');
                });
                if (seat.selectedOptions[0]?.parentElement.disabled !== false) {
                    seat.value = firstVisible.value;
                }
            };

            const render = () => {
                const tier = form.querySelector('input[name="ticket_type"]:checked');
                const count = Math.min(10, Math.max(1, parseInt(qty.value, 10) || 1));
                const price = Number(tier.dataset.price);
                const name = nameInput.value.trim();

                document.documentElement.style.setProperty('--tier', colors[tier.dataset.tier]);
                set('tier', tier.value);
                set('name', name || '—');
                set('seat', seat.value);
                set('qty', count + ' tiket');
                set('line', `Tiket ${count} × ${rupiah(price)}`);
                set('subtotal', rupiah(price * count));
                set('fee', rupiah(fee * count));
                set('total', rupiah((price + fee) * count));

                const hash = [...(name + tier.value + seat.value + count)].reduce((h, c) => (h * 31 + c.charCodeAt(0)) % 10000, 7);
                out('code').textContent = 'ME-' + String(hash).padStart(4, '0');
            };

            form.addEventListener('change', (event) => {
                if (event.target.name === 'ticket_type') syncSeats(event.target.dataset.tier);
                render();
            });
            form.addEventListener('input', render);

            syncSeats(form.querySelector('input[name="ticket_type"]:checked').dataset.tier);
            render();
        })();
    </script>

    {{-- Supabase Realtime (Week 11): show bookings the moment anyone makes one. --}}
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2.45.4/dist/umd/supabase.min.js"
            integrity="sha384-GFr3yTh5lJznCbZfpTtXnwboFsxqtTQoeTZCRHhE0579KrRmlCzen5AA8ohaB5ug" crossorigin="anonymous"></script>
    <script>
        (() => {
            const url = @json(config('services.supabase.url'));
            const key = @json(config('services.supabase.key'));
            if (!url || !key || !window.supabase) return;

            const supabase = window.supabase.createClient(url, key, { realtime: { params: { eventsPerSecond: 10 } } });
            const list = document.getElementById('live-list');
            const tierColor = { 'VIP Lounge': 'vip', 'Gold Zone': 'gold', 'Regular Seat': 'reg' };
            const shown = new Set();

            const addBooking = (row, isNew) => {
                if (shown.has(row.id)) return;
                shown.add(row.id);
                list.querySelector('.live-empty')?.remove();

                const item = document.createElement('li');
                item.className = 'live-item' + (isNew ? ' live-new' : '');
                item.style.setProperty('--band', `var(--${tierColor[row.ticket_type] ?? 'reg'})`);
                item.innerHTML = '<span class="live-band"></span><span class="live-what"></span><span class="live-seat"></span><time></time>';
                item.querySelector('.live-what').textContent = `${row.quantity}× ${row.ticket_type}`;
                item.querySelector('.live-seat').textContent = row.seat;
                const time = item.querySelector('time');
                time.dateTime = row.created_at;
                time.textContent = new Date(row.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

                list.prepend(item);
                while (list.children.length > 6) list.lastElementChild.remove();
            };

            // Only non-personal columns: the database refuses name, email and phone to this key.
            supabase.from('registrations')
                .select('id, ticket_type, quantity, seat, created_at')
                .order('created_at', { ascending: false })
                .limit(6)
                .then(({ data }) => (data ?? []).reverse().forEach((row) => addBooking(row, false)));

            supabase.channel('realtime-registrations')
                .on('postgres_changes', { event: 'INSERT', schema: 'public', table: 'registrations' },
                    (payload) => addBooking(payload.new, true))
                .subscribe();
        })();
    </script>
</body>
</html>
