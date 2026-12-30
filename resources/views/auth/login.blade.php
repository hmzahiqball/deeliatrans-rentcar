<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Deelia Trans Rent Car</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="bg-slate-900 px-6 py-6 text-white">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-red-700 flex items-center justify-center font-extrabold text-xl">D</div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight">DEELIA TRANS</h1>
                    <p class="text-xs text-slate-300">Tour N Travel • Rent Car Operations</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <h2 class="text-base font-bold text-slate-900">Masuk Dashboard Admin</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola armada, cek fisik 4 sisi, monitoring rental & transaksi.</p>
            </div>

            @if($errors->any())
                <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', 'owner@deeliatrans.id') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" id="password" value="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
            </div>

            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Masuk ke Dashboard
            </button>

            <div class="pt-3 border-t border-slate-200 text-xs text-slate-600 space-y-1.5">
                <div class="font-semibold text-slate-700">Akun Demo Prototipe:</div>
                <div class="flex items-center justify-between bg-slate-50 px-3 py-1.5 rounded border border-slate-200">
                    <span><strong>Owner:</strong> owner@deeliatrans.id / password</span>
                    <button type="button" onclick="document.getElementById('email').value='owner@deeliatrans.id';document.getElementById('password').value='password'" class="text-red-700 font-semibold hover:underline">Isi</button>
                </div>
                <div class="flex items-center justify-between bg-slate-50 px-3 py-1.5 rounded border border-slate-200">
                    <span><strong>Admin:</strong> admin@deeliatrans.id / password</span>
                    <button type="button" onclick="document.getElementById('email').value='admin@deeliatrans.id';document.getElementById('password').value='password'" class="text-red-700 font-semibold hover:underline">Isi</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
