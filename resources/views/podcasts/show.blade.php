<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $podcast['title'] }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-white">
    <!-- Top bar -->
    <header class="sticky top-0 z-50 border-b border-white/10 bg-black/20 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('podcasts.index') }}"
               class="inline-flex items-center gap-2 rounded-xl px-4 py-2 bg-white/10 hover:bg-white/15 border border-white/10 transition font-semibold">
                ← Podcasts
            </a>

            <a href="{{ url('/') }}"
               class="rounded-xl px-4 py-2 bg-white/10 hover:bg-white/15 border border-white/10 transition font-semibold">
                回首頁
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <!-- Cover -->
            <div class="lg:col-span-2">
                <div class="rounded-3xl overflow-hidden border border-white/10 bg-white/5 shadow-2xl shadow-black/30">
                    <img src="{{ $podcast['cover'] }}" class="w-full aspect-square object-cover" alt="cover" />
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($podcast['tags'] as $t)
                        <span class="text-xs rounded-full bg-indigo-500/15 border border-indigo-400/20 px-3 py-1 text-indigo-100">
                            {{ $t }}
                        </span>
                    @endforeach
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <a href="{{ route('podcasts.show', ['id' => $podcast['id']]) }}"
                       class="rounded-2xl px-4 py-3 bg-indigo-500 hover:bg-indigo-400 transition font-semibold text-center shadow-lg shadow-indigo-500/20">
                        Reload
                    </a>
                    <a href="{{ route('podcasts.show', ['id' => 456]) }}"
                       class="rounded-2xl px-4 py-3 bg-white/10 hover:bg-white/15 border border-white/10 transition font-semibold text-center">
                        快速測試 456
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="lg:col-span-3">
                <div class="rounded-3xl border border-white/10 bg-white/5 shadow-2xl shadow-black/30 p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h1 class="text-3xl font-black tracking-tight">{{ $podcast['title'] }}</h1>
                            <p class="mt-1 text-white/70">
                                Author：<span class="font-semibold text-white">{{ $podcast['author'] }}</span>
                                <span class="text-white/40">·</span>
                                Podcast ID：<span class="font-semibold text-white">{{ $podcast['id'] }}</span>
                            </p>
                        </div>

                        <span class="text-xs rounded-full bg-emerald-500/15 border border-emerald-300/20 px-3 py-1 text-emerald-100">
                            DI Service: AppleMusic
                        </span>
                    </div>

                    <p class="mt-5 text-white/75 leading-relaxed">
                        {{ $podcast['description'] }}
                    </p>

                    <div class="mt-8">
                        <h2 class="text-xl font-black">Episodes</h2>
                        <div class="mt-3 overflow-hidden rounded-2xl border border-white/10">
                            <table class="w-full text-sm">
                                <thead class="bg-white/5 text-white/70">
                                    <tr>
                                        <th class="text-left px-4 py-3">Title</th>
                                        <th class="text-left px-4 py-3">Duration</th>
                                        <th class="text-left px-4 py-3">Published</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/10">
                                    @foreach($podcast['episodes'] as $ep)
                                        <tr class="hover:bg-white/5 transition">
                                            <td class="px-4 py-3 font-semibold">{{ $ep['title'] }}</td>
                                            <td class="px-4 py-3 text-white/80">{{ $ep['duration'] }}</td>
                                            <td class="px-4 py-3 text-white/60">{{ $ep['published_at'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 rounded-2xl border border-white/10 bg-black/20 p-4 text-sm text-white/70">
                            <span class="font-semibold text-white">提示：</span>
                            你現在看到的資料，是 Controller 透過 <span class="font-mono text-indigo-200">AppleMusic</span> 服務取得，
                            服務是用「建構子依賴注入」進 Controller 的。
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('podcasts.index') }}"
                       class="rounded-xl px-4 py-2 bg-white/10 hover:bg-white/15 border border-white/10 transition font-semibold">
                        回列表
                    </a>
                    <a href="{{ url('/podcasts/100') }}"
                       class="rounded-xl px-4 py-2 bg-white/10 hover:bg-white/15 border border-white/10 transition font-semibold">
                        看 id=100
                    </a>
                    <a href="{{ url('/podcasts/88') }}"
                       class="rounded-xl px-4 py-2 bg-white/10 hover:bg-white/15 border border-white/10 transition font-semibold">
                        看 id=88
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>