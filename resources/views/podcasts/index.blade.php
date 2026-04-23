<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Podcasts</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-white">
    <header class="border-b border-white/10 bg-black/20 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-5 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black tracking-tight">Podcasts</h1>
                <p class="text-white/60 text-sm mt-1">AppleMusic 服務模擬資料（DI 注入）</p>
            </div>
            <a href="{{ url('/') }}"
               class="rounded-xl px-4 py-2 bg-white/10 hover:bg-white/15 border border-white/10 transition font-semibold">
                回首頁
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($podcasts as $p)
                <a href="{{ route('podcasts.show', ['id' => $p['id']]) }}"
                   class="group rounded-2xl border border-white/10 bg-white/5 hover:bg-white/10 transition overflow-hidden shadow-xl shadow-black/20">
                    <div class="aspect-square overflow-hidden">
                        <img src="{{ $p['cover'] }}"
                             class="h-full w-full object-cover group-hover:scale-105 transition duration-300"
                             alt="cover" />
                    </div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-black leading-tight">{{ $p['title'] }}</h2>
                                <p class="text-sm text-white/60 mt-1">{{ $p['author'] }}</p>
                            </div>
                            <span class="text-xs rounded-full bg-white/10 border border-white/10 px-2 py-1 text-white/70">
                                ID {{ $p['id'] }}
                            </span>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($p['tags'] as $t)
                                <span class="text-xs rounded-full bg-indigo-500/15 border border-indigo-400/20 px-2 py-1 text-indigo-100">
                                    {{ $t }}
                                </span>
                            @endforeach
                        </div>

                        <p class="mt-3 text-sm text-white/70 line-clamp-2">
                            {{ $p['description'] }}
                        </p>

                        <div class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-200 group-hover:text-indigo-100">
                            查看詳情 →
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </main>
</body>
</html>