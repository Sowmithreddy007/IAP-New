<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SPECANCIENS | Industry Awareness Portal</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Noto+Serif+Devanagari:wght@400;550;700&family=Tiro+Devanagari+Sanskrit:ital@0;1&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .font-hand {
                font-family: 'Kalam', cursive;
            }
            .border-3 {
                border-width: 3px;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-claude-50 text-claude-900 min-h-screen flex flex-col relative overflow-x-hidden">
        
        <div class="relative z-10 flex flex-col min-h-screen">
            <header class="w-full bg-claude-50/80 backdrop-blur-md border-b border-claude-200 sticky top-0 z-50 transition-all">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-claude-900">SPECANCIENS</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="https://www.cb.specanciens.com/mentors" target="_blank" class="text-claude-800 hover:text-claude-900 text-sm font-medium transition">Mentors</a>
                        @if (Route::has('login'))
                            <nav class="flex items-center gap-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-claude-800 hover:text-claude-900 transition">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="text-sm font-medium text-claude-800 hover:text-claude-900 transition">Log in</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn-primary">Register</a>
                                    @endif
                                @endauth
                            </nav>
                        @endif
                    </div>
                </div>
            </header>

            <!-- Hero Section -->
            <main class="flex-grow flex flex-col pt-16 pb-16">
                <!-- 2-Column Hero Header -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-12 pb-16 border-b border-claude-200 animate-fade-in">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-start">
                        <div class="lg:col-span-7">
                            <h1 class="text-[44px] sm:text-[56px] lg:text-[72px] font-sans font-bold tracking-tight text-claude-900 leading-[1.08] text-left">
                                Industry <span class="underline decoration-4 underline-offset-[10px] decoration-claude-900">awareness</span> and <span class="underline decoration-4 underline-offset-[10px] decoration-claude-900">resources</span> that guide future engineers
                            </h1>
                        </div>
                        <div class="lg:col-span-5 lg:pt-4">
                            <p class="text-lg sm:text-xl text-claude-800 leading-relaxed font-serif text-left">
                                Industry Awareness Portal is dedicated to bridge the gap between academic curriculum and the rapidly evolving technology landscape. We provide AI-curated tech industry trends and structured learning roadmaps designed to help engineering students navigate their careers.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Sanskrit Quote Banner -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full border-b border-claude-200 py-6 flex items-center justify-center animate-fade-in">
                    <blockquote class="text-[28px] sm:text-[40px] lg:text-[56px] text-claude-900/[1] text-center font-bold leading-none tracking-normal select-none" style="font-family: 'Noto Serif Devanagari', 'Tiro Devanagari Sanskrit', serif;">
                        ज्ञानं परमं ध्येयम्
                    </blockquote>
                </div>

                <!-- Latest Trend Widget Section -->
                <div class="mt-8 w-full animate-slide-up">
                @if($latestTrend)
                <!-- Latest Trend Section -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="relative bg-white border-4 border-black rounded-[15px_4px_12px_6px/4px_12px_6px_15px] p-8 sm:p-10 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                        <!-- Tape decoration -->
                        <div class="absolute -top-4 left-6 bg-[#FBE3B5] px-6 py-1 border-2 border-black transform -rotate-1 shadow-sm font-hand text-sm font-bold uppercase tracking-wider text-black">
                            Latest Tech Trend Analysis
                        </div>

                        <div class="flex items-center gap-3 mb-6 border-b-2 border-black/10 pb-4 mt-2">
                            <div class="p-2 bg-[#E3F2FD] rounded-lg border-2 border-black">
                                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-hand font-bold text-black">{{ $latestTrend->title }}</h2>
                        </div>
                        <p class="text-gray-800 text-lg mb-8 leading-relaxed font-serif">
                            {{ $latestTrend->summary }}
                        </p>
                        
                        @if(!empty($latestTrend->bullet_points))
                        <!-- 4-Dimension Trend Insight Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                            @php
                                $dimensions = [
                                    'tech' => ['title' => 'Key Technologies', 'bg' => 'bg-[#E8F5E9]', 'rot' => 'rounded-[20px_8px_15px_6px/6px_15px_8px_20px]'],
                                    'use_cases' => ['title' => 'Real-World Use Cases', 'bg' => 'bg-[#FCE4EC]', 'rot' => 'rounded-[8px_20px_6px_15px/15px_6px_20px_8px]'],
                                    'market' => ['title' => 'Job Market Impact', 'bg' => 'bg-[#E3F2FD]', 'rot' => 'rounded-[15px_6px_20px_8px/8px_20px_6px_15px]'],
                                    'actions' => ['title' => 'Actionable Next Steps', 'bg' => 'bg-[#FFF9C4]', 'rot' => 'rounded-[6px_15px_8px_20px/20px_8px_15px_6px]']
                                ];
                                
                                // Map old numeric keys if present (fallback)
                                $bullets = $latestTrend->bullet_points;
                                if (isset($bullets['1']) || isset($bullets[1])) {
                                    $bullets = [
                                        'tech' => $bullets['1'] ?? $bullets[1] ?? [],
                                        'use_cases' => $bullets['2'] ?? $bullets[2] ?? [],
                                        'market' => $bullets['3'] ?? $bullets[3] ?? [],
                                        'actions' => $bullets['4'] ?? $bullets[4] ?? [],
                                    ];
                                }
                            @endphp
                            @foreach(['tech', 'use_cases', 'market', 'actions'] as $key)
                                @if(isset($bullets[$key]) && !empty($bullets[$key]))
                                <div class="{{ $dimensions[$key]['bg'] }} {{ $dimensions[$key]['rot'] }} p-6 border-3 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] relative transition-all duration-200 hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                                    <h4 class="font-hand font-bold text-lg sm:text-xl text-black border-b border-black/10 pb-2 mb-4">
                                        {{ $dimensions[$key]['title'] }}
                                    </h4>
                                    <ul class="space-y-3">
                                        @foreach((array)$bullets[$key] as $bullet)
                                            <li class="flex items-start">
                                                <!-- Sketchy checkbox checkmark icon -->
                                                <div class="mt-1 flex-shrink-0 w-5 h-5 border-2 border-black rounded-[4px_10px_5px_8px/8px_5px_10px_4px] flex items-center justify-center bg-white mr-3">
                                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </div>
                                                <span class="text-sm sm:text-base text-gray-800 font-serif leading-tight">{{ $bullet }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                            @endforeach
                        </div>
                        @endif
                        
                        <div class="mt-10 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm border-t-2 border-black/10 pt-6">
                            <div>
                                @if($latestTrend->article)
                                    <a href="{{ route('articles.show', $latestTrend) }}" class="inline-flex items-center gap-2 font-hand font-bold text-lg text-black hover:underline transition group">
                                        Read Weekly Deep Dive
                                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </a>
                                @endif
                            </div>
                            <div class="text-gray-500 text-xs font-bold uppercase tracking-wider">
                                AI Generated &bull; {{ $latestTrend->published_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                </div>

                <!-- Roadmaps Section -->
                <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 w-full border-t border-claude-200 mt-16 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="mb-12 text-left">
                        <h2 class="text-3xl font-bold tracking-tight text-claude-900">Curriculum Roadmaps</h2>
                        <p class="text-lg text-claude-800 font-serif mt-2">Tailored learning paths structured for each year of engineering study.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($roadmaps as $roadmap)
                            <a href="{{ route('roadmaps.show', $roadmap) }}" class="block group">
                                <div class="claude-card p-8 h-full flex flex-col justify-between items-start text-left bg-white">
                                    <div>
                                        <div class="text-xs uppercase tracking-wider text-claude-900 font-bold mb-4 bg-claude-100 inline-block px-2.5 py-1 rounded">
                                            Year {{ $roadmap->year }}
                                        </div>
                                        <h3 class="text-xl font-bold text-claude-900 group-hover:text-black transition-colors">{{ $roadmap->title }}</h3>
                                        <p class="text-sm text-claude-800 font-serif mt-3">
                                            Explore the recommended technical curriculum, topics, and skill matrices structured for year {{ $roadmap->year }}.
                                        </p>
                                    </div>
                                    <div class="mt-6 flex items-center text-xs font-bold uppercase tracking-wider text-claude-900 group-hover:underline">
                                        View Roadmap
                                        <svg class="w-3.5 h-3.5 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-claude-50 mt-auto py-12 border-t border-claude-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center text-sm text-claude-800">
                    <p>&copy; {{ date('Y') }} SPECANCIENS.</p>
                    <div class="mt-4 md:mt-0 space-x-6 flex">
                        <a href="#" class="hover:text-claude-500 transition">Privacy Policy</a>
                        <a href="#" class="hover:text-claude-500 transition">Terms of Service</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
