<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Kantin App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at 75% 15%, rgba(99, 102, 241, 0.20), transparent 38%),
                radial-gradient(circle at 20% 85%, rgba(168, 85, 247, 0.14), transparent 40%),
                #06070c;
            color: #e4e4e7;
        }
        .login-card {
            background: linear-gradient(180deg, rgba(18, 21, 36, 0.95) 0%, rgba(10, 12, 21, 0.99) 100%);
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.85), inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }
        .input-dark {
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .input-dark:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(129, 140, 248, 0.7);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        .brand-badge {
            box-shadow: 0 8px 24px rgba(124, 92, 255, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.35);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-5 selection:bg-indigo-500/30 selection:text-indigo-200">

    <div class="w-full max-w-md">
        <!-- Back Link -->
        <div class="mb-5">
            <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-400 hover:text-white transition">
                ← Kembali ke Halaman Utama
            </a>
        </div>

        <div class="login-card rounded-3xl p-7 sm:p-8">
            <!-- Brand -->
            <div class="flex items-center gap-3.5 mb-6">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-400 via-indigo-500 to-purple-600 flex items-center justify-center text-xl brand-badge shrink-0">
                    🏪
                </div>
                <div>
                    <h1 class="text-lg font-extrabold text-white tracking-wide leading-tight">KANTIN APP</h1>
                    <p class="text-[11px] font-semibold text-indigo-300/80 uppercase tracking-wider">Administrator Login</p>
                </div>
            </div>

            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Selamat Datang Kembali</h2>
                <p class="text-xs sm:text-sm text-zinc-400 mt-1">Masuk untuk mengelola produk, transaksi, dan laporan kantin.</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-5 px-4 py-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs sm:text-sm">
                    ⚠️ <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs sm:text-sm">
                    ✅ <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label for="username" class="block text-xs font-semibold text-zinc-300 mb-1.5">Username atau Email</label>
                    <input id="username" name="username" type="text" required autocomplete="username"
                           value="<?= esc(old('username')) ?>"
                           placeholder="Masukkan username atau email"
                           class="input-dark w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-zinc-500">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold text-zinc-300">Password</label>
                    </div>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               placeholder="Masukkan password"
                               class="input-dark w-full px-4 py-2.5 pr-11 rounded-xl text-sm text-white placeholder-zinc-500">
                        <button type="button" id="togglePassword"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-white text-xs px-1.5 py-1 transition cursor-pointer">
                            👁️
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1 text-xs">
                    <label class="inline-flex items-center gap-2 text-zinc-400 cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1" class="rounded border-white/20 bg-white/5 text-indigo-500 focus:ring-0">
                        <span>Ingat saya</span>
                    </label>
                    <span class="text-zinc-500">v1.0</span>
                </div>

                <button type="submit"
                        class="w-full mt-2 py-3 rounded-xl bg-gradient-to-r from-indigo-500 via-purple-600 to-indigo-600 hover:brightness-110 text-white font-bold text-sm shadow-lg shadow-indigo-950/80 transition cursor-pointer">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <p class="text-center text-[11px] text-zinc-500 mt-5">
            © Kantin App • 2026 — Designed for smarter business
        </p>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                btn.textContent = isPassword ? '🙈' : '👁️';
            });
        })();
    </script>
</body>
</html>