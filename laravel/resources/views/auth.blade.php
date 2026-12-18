@php $isRegister = $mode === 'register'; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Midnight Echo · {{ $isRegister ? 'Daftar' : 'Masuk' }}</title>
    @include('partials.styles')
</head>
<body>
    <header class="hero">
        <div class="rings" aria-hidden="true"></div>
        <p class="eyebrow">Konser langsung · Main Stage</p>
        <h1 class="title">
            <span class="word">Midnight</span>
            <span class="echo"><span>Echo</span><span aria-hidden="true">Echo</span><span aria-hidden="true">Echo</span><span aria-hidden="true">Echo</span></span>
        </h1>
    </header>

    <main class="wrap">
        <form class="ticket auth" method="POST" action="{{ route($isRegister ? 'register.store' : 'login.store') }}" novalidate>
            @csrf
            <div class="ticket-main">
                <h2>{{ $isRegister ? 'Buat akun' : 'Masuk' }}</h2>
                <p class="lede">{{ $isRegister ? 'Daftar sekali, lalu pesan tiket kapan saja.' : 'Masuk untuk memesan tiket.' }}</p>

                @if (session('success'))
                    <div class="notice notice-success" role="status">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="notice notice-error" role="alert">
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                <div class="grid">
                    @if ($isRegister)
                        <div>
                            <label class="label" for="name">Nama lengkap</label>
                            <input id="name" name="name" type="text" autocomplete="name"
                                   value="{{ old('name') }}" required @error('name') aria-invalid="true" @enderror>
                            @error('name') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    @endif
                    <div>
                        <label class="label" for="email">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@email.com"
                               value="{{ old('email') }}" required @error('email') aria-invalid="true" @enderror>
                        @error('email') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="password">Password{{ $isRegister ? ' (min. 6 karakter)' : '' }}</label>
                        <input id="password" name="password" type="password" autocomplete="{{ $isRegister ? 'new-password' : 'current-password' }}"
                               required @error('password') aria-invalid="true" @enderror>
                        @error('password') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    @if ($isRegister)
                        <div>
                            <label class="label" for="password_confirmation">Ulangi password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                        </div>
                    @endif
                </div>

                <button class="submit" type="submit">{{ $isRegister ? 'Daftar' : 'Masuk' }} <span aria-hidden="true">→</span></button>

                <p class="auth-switch">
                    @if ($isRegister)
                        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                    @else
                        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
                    @endif
                </p>
            </div>
        </form>
    </main>
</body>
</html>
