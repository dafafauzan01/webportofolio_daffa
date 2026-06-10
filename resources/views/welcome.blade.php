<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - {{ $user->nama ?? 'Daffa' }}</title>
    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <style>
        :root {
            --bg-main: #f8fafc;
            --bg-card: #ffffff;
            --bg-nav: #ffffff;
            --border-color: #e2e8f0;
            --text-main: #1e293b;
            --text-title: #0f172a;
            --text-muted: #475569;
            --bg-badge: #f1f5f9;
            --text-badge: #334155;
            color-scheme: light;
        }

        :root.dark {
            --bg-main: #0f172a;
            --bg-card: #1e293b;
            --bg-nav: #1e293b;
            --border-color: #334155;
            --text-main: #f1f5f9;
            --text-title: #ffffff;
            --text-muted: #cbd5e1;
            --bg-badge: #334155;
            --text-badge: #e2e8f0;
            color-scheme: dark;
        }

        body { background-color: var(--bg-main); color: var(--text-main); }
        nav { background-color: var(--bg-nav); border-color: var(--border-color); }
        .card-portfolio { background-color: var(--bg-card); border-color: var(--border-color); }
        .text-title-custom { color: var(--text-title); }
        .text-muted-custom { color: var(--text-muted); }
        .badge-custom { background-color: var(--bg-badge); color: var(--text-badge); }
        
        html { scroll-behavior: smooth; }
    </style>
    
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
</head>
<body class="antialiased transition-colors duration-300">

    <nav class="border-b sticky top-0 z-50 shadow-xs transition-colors duration-300">
        <div class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-indigo-600 dark:text-indigo-400 tracking-wide">
                <a href="#">{{ $user->nama ?? 'Daffa' }}</a>
            </h1>
            
            <div class="hidden md:flex items-center gap-6 text-sm font-semibold">
                <a href="#profile" class="text-muted-custom hover:text-indigo-600 transition">Profil</a>
                <a href="#skills" class="text-muted-custom hover:text-indigo-600 transition">Skills</a>
                <a href="#experiences" class="text-muted-custom hover:text-indigo-600 transition">Pengalaman</a>
                <a href="#projects" class="text-muted-custom hover:text-indigo-600 transition">Proyek</a>
                <a href="#contact" class="text-muted-custom hover:text-indigo-600 transition">Kontak</a>
            </div>
            
            <div class="flex items-center gap-4">
                <button onclick="toggleTheme()" class="p-2 rounded-lg bg-indigo-50 dark:bg-slate-700 text-indigo-600 dark:text-indigo-300 hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M16.243 17.657l.707.707M6.343 6.343l.707-.707M12 5a7 7 0 100 14 7 7 0 000-14z"/></svg>
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-6 py-12 space-y-16">
        
        <header id="profile" class="scroll-mt-24 card-portfolio p-8 rounded-2xl shadow-xs border flex flex-col md:flex-row items-center gap-8 transition-colors duration-300">
            @if(!empty($user->profiles->photo_profile) && File::exists(public_path('storage/' . $user->profiles->photo_profile)))
                <img src="{{ asset('storage/' . $user->profiles->photo_profile) }}" alt="Foto {{ $user->nama }}" class="w-32 h-32 rounded-full object-cover shadow-md border-2 border-indigo-600 shrink-0">
            @elseif(!empty($user->profiles->photo_profile) && (str_starts_with($user->profiles->photo_profile, 'http') || str_contains($user->profiles->photo_profile, '/')) )
                <img src="{{ asset('storage/' . $user->profiles->photo_profile) }}" alt="Foto {{ $user->nama }}" class="w-32 h-32 rounded-full object-cover shadow-md border-2 border-indigo-600 shrink-0">
            @else
                <div class="w-32 h-32 bg-indigo-600 rounded-full flex items-center justify-center text-white text-5xl font-black shadow-md shrink-0">
                    {{ substr($user->nama ?? 'D', 0, 1) }}
                </div>
            @endif

            <div class="space-y-3 text-center md:text-left">
                <h2 class="text-3xl font-extrabold text-title-custom">{{ $user->nama ?? 'Daffa' }}</h2>
                <p class="text-indigo-600 dark:text-indigo-400 font-semibold text-lg"><span>@</span>{{ $user->profiles->username ?? 'daffa_developer' }}</p>
                <p class="text-muted-custom leading-relaxed max-w-2xl">{{ $user->profiles->short_bio ?? 'Belum ada bio singkat.' }}</p>
                <div class="text-sm text-slate-500 dark:text-slate-400 flex flex-wrap justify-center md:justify-start gap-4 pt-2">
                    <span>📍 {{ $user->profiles->location ?? 'Indonesia' }}</span>
                    <span>📅 {{ $user->profiles->date_of_birth ?? '-' }}</span>
                </div>
            </div>
        </header>

        <section class="grid md:grid-cols-2 gap-6">
            <div class="card-portfolio p-6 rounded-xl shadow-xs border space-y-2">
                <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-400">Visi Profesional</h3>
                <p class="text-muted-custom text-sm leading-relaxed">{{ $user->profiles->professional_vision ?? 'Belum diisi.' }}</p>
            </div>
            <div class="card-portfolio p-6 rounded-xl shadow-xs border space-y-2">
                <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-400">Misi</h3>
                <p class="text-muted-custom text-sm leading-relaxed">{{ $user->profiles->mission ?? 'Belum diisi.' }}</p>
            </div>
        </section>

        <section id="skills" class="scroll-mt-24 space-y-4">
            <h3 class="text-2xl font-bold text-title-custom flex items-center gap-2">⚡ Keahlian & Skills</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @forelse($user->skills ?? [] as $skill)
                    <div class="card-portfolio p-4 rounded-xl shadow-xs border space-y-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-500 dark:text-indigo-400">{{ $skill->category ?? 'General' }}</span>
                        <h4 class="font-bold text-title-custom">{{ $skill->skill_name }}</h4>
                        <span class="inline-block text-xs font-semibold px-2 py-1 bg-indigo-50 dark:bg-slate-700 text-indigo-600 dark:text-indigo-300 rounded-md">{{ $skill->proficiency_level }}</span>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm italic col-span-full">Belum ada data keahlian.</p>
                @endforelse
            </div>
        </section>

        <section id="experiences" class="scroll-mt-24 space-y-4">
            <h3 class="text-2xl font-bold text-title-custom flex items-center gap-2">💼 Pengalaman Kerja</h3>
            <div class="space-y-4">
                @forelse($user->experiences ?? [] as $exp)
                    <div class="card-portfolio p-6 rounded-xl shadow-xs border flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                        <div class="space-y-1">
                            <h4 class="font-bold text-lg text-title-custom">{{ $exp->position_title }}</h4>
                            <p class="text-indigo-600 dark:text-indigo-400 font-medium text-sm">{{ $exp->organization_name }}</p>
                            <p class="text-muted-custom text-sm pt-2 leading-relaxed">{{ $exp->description }}</p>
                        </div>
                        <div class="text-xs font-bold badge-custom px-3 py-1 rounded-full shrink-0 w-fit">
                            {{ $exp->start_date }} - {{ $exp->is_current ? 'Sekarang' : $exp->end_date }}
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm italic">Belum ada data pengalaman kerja.</p>
                @endforelse
            </div>
        </section>

        <section id="projects" class="scroll-mt-24 space-y-4">
            <h3 class="text-2xl font-bold text-title-custom flex items-center gap-2">🚀 Proyek / Portofolio</h3>
            <div class="grid md:grid-cols-2 gap-6">
                @forelse($user->projects ?? [] as $project)
                    <div class="card-portfolio rounded-xl shadow-xs border overflow-hidden flex flex-col">
                        
                        @if(!empty($project->thumbnail) && File::exists(public_path('storage/' . $project->thumbnail)))
                            <div class="w-full h-48 overflow-hidden bg-slate-100 dark:bg-slate-700">
                                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="Thumbnail {{ $project->project_title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                        @elseif(!empty($project->thumbnail))
                            <div class="w-full h-48 overflow-hidden bg-slate-100 dark:bg-slate-700">
                                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="Thumbnail {{ $project->project_title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                        @endif

                        <div class="p-6 space-y-3 flex-1">
                            <div class="flex justify-between items-start gap-2">
                                <span class="text-xs font-bold text-indigo-500 dark:text-indigo-400 uppercase tracking-wide">{{ $project->project_type ?? 'Web App' }}</span>
                                @if($project->is_ongoing)
                                    <span class="text-xs font-medium px-2 py-0.5 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 rounded-full border border-emerald-200 dark:border-emerald-800">Ongoing</span>
                                @endif
                            </div>
                            <h4 class="font-bold text-lg text-title-custom">{{ $project->project_title }}</h4>
                            <p class="text-muted-custom text-sm leading-relaxed">{{ $project->description }}</p>
                            <p class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50/50 dark:bg-slate-700/50 p-2 rounded-md border border-indigo-100/50 dark:border-slate-600">🛠️ {{ $project->technologies }}</p>
                        </div>
                        <div class="bg-indigo-50/20 dark:bg-slate-900/30 px-6 py-4 border-t border-slate-100 dark:border-slate-700 flex gap-4 text-xs font-bold">
                            @if($project->project_url)
                                <a href="{{ $project->project_url }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline">Live Demo ↗</a>
                            @endif
                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank" class="text-muted-custom hover:text-indigo-600 transition">GitHub ↗</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm italic col-span-full">Belum ada data proyek.</p>
                @endforelse
            </div>
        </section>

        <footer id="contact" class="scroll-mt-24 bg-slate-900 dark:bg-slate-950 text-white p-8 rounded-2xl text-center space-y-4 shadow-md">
            <h3 class="text-xl font-bold">Hubungi Saya</h3>
            <div class="flex flex-wrap justify-center gap-4 pt-2">
                @forelse($user->contacts ?? [] as $contact)
                    @if($contact->is_public)
                        <div class="bg-slate-800 dark:bg-slate-900 px-4 py-2 rounded-lg border border-slate-700 text-sm shadow-xs">
                            <span class="font-bold text-indigo-400">{{ $contact->contact_type }}:</span> 
                            <span class="text-slate-200">{{ $contact->contact_value }}</span>
                        </div>
                    @endif
                @empty
                    <p class="text-slate-500 text-xs italic">Email: {{ $user->email ?? 'dafa@gmail.com' }}</p>
                @endforelse
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-600 pt-6 border-t border-slate-800 dark:border-slate-900">
                &copy; {{ date('Y') }} {{ $user->nama ?? 'Daffa' }}. Hak Cipta Dilindungi.
            </div>
        </footer>

    </div>
</body>
</html>