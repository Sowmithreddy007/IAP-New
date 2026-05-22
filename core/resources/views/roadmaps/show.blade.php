<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $roadmap->title }} - SPECANCIENS IAP</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .bg-grid {
                background-color: #FAF8F4;
                background-image: 
                    linear-gradient(to right, rgba(25, 25, 25, 0.04) 1px, transparent 1px),
                    linear-gradient(to bottom, rgba(25, 25, 25, 0.04) 1px, transparent 1px);
                background-size: 24px 24px;
            }
            .font-hand {
                font-family: 'Kalam', cursive;
            }
            .border-3 {
                border-width: 3px;
            }
        </style>
    </head>
    <body class="antialiased bg-grid text-claude-900 min-h-screen flex flex-col">
        <div class="min-h-screen flex flex-col relative z-10">
            <!-- Navigation -->
            <header class="w-full bg-[#FAF8F4]/80 backdrop-blur-md border-b border-black/10 sticky top-0 z-50 transition-all">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-claude-900">SPECANCIENS</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="text-claude-800 hover:text-claude-900 text-sm font-medium transition flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Back to Home
                        </a>
                    </div>
                </div>
            </header>

            <main class="flex-grow py-12 animate-fade-in">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 w-full" x-data="{ 
                    structure: {{ json_encode($roadmap->structure) }},
                    activeCategory: 0
                }">
                    <!-- Header Card -->
                    <div class="relative bg-white border-4 border-black rounded-[15px_4px_12px_6px/4px_12px_6px_15px] p-8 mb-12 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <!-- Decorative tape / sticky note style -->
                        <div class="absolute -top-4 left-6 bg-amber-250 bg-[#FBE3B5] px-6 py-1 border-2 border-black transform -rotate-1 shadow-sm font-hand text-sm font-bold uppercase tracking-wider text-black">
                            Curriculum Guide
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-hand font-bold text-black mb-3">
                            {{ $roadmap->title }}
                        </h1>
                        <p class="text-base text-gray-700 font-serif leading-relaxed">
                            Click on any subject banner on the left to see its core concepts, projects, and target skill list on the right.
                        </p>
                    </div>

                    <!-- Sketch Diagram Workspace -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch min-h-[500px]">
                        
                        <!-- Left Column: Main Topics (Categories) -->
                        <div class="lg:col-span-5 flex flex-col gap-6 justify-center">
                            <template x-for="(category, index) in structure.children" :key="index">
                                <div @click="activeCategory = index" 
                                     class="cursor-pointer border-3 border-black p-6 rounded-[25px_10px_20px_8px/8px_20px_10px_25px] transform transition-all duration-200 hover:-translate-y-1 active:translate-y-0 select-none"
                                     :class="{
                                         'scale-[1.02] shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]': activeCategory === index,
                                         'shadow-[3px_3px_0px_0px_rgba(0,0,0,0.5)] opacity-85 hover:opacity-100': activeCategory !== index,
                                         'bg-[#E8F5E9]': index % 4 === 0, // Soft Mint Green
                                         'bg-[#FCE4EC]': index % 4 === 1, // Soft Pink
                                         'bg-[#E3F2FD]': index % 4 === 2, // Soft Sky Blue
                                         'bg-[#FFF9C4]': index % 4 === 3  // Soft Butter Yellow
                                     }">
                                    <div class="flex items-center gap-4">
                                        <!-- Sketchy bulb or pointer -->
                                        <div class="flex-shrink-0 p-2 bg-white/60 rounded-full border-2 border-black">
                                            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-xl sm:text-2xl font-hand font-bold text-black" x-text="category.name"></h3>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Middle Column: Bracket SVG Connector -->
                        <div class="hidden lg:flex lg:col-span-2 items-center justify-center relative">
                            <!-- Draw a curvy hand-sketched bracket using SVG -->
                            <svg class="w-full h-4/5 text-black opacity-80" viewBox="0 0 100 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M 10,20 C 35,20 20,95 45,95 C 20,95 35,180 10,180" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                                <path d="M 45,95 L 90,95" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                                <path d="M 80,85 L 90,95 L 80,105" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                            </svg>
                        </div>

                        <!-- Right Column: Detail Content (Checklist & Notebook) -->
                        <div class="lg:col-span-5 flex items-center">
                            <div class="w-full bg-[#FAF6EB] border-4 border-black rounded-[10px_20px_8px_15px/20px_10px_15px_8px] p-8 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] min-h-[400px] flex flex-col justify-between relative">
                                <!-- Notebook ring decorations -->
                                <div class="absolute -top-4 left-1/4 flex gap-4">
                                    <div class="w-4 h-8 bg-gray-400 rounded-full border-2 border-black transform -rotate-12"></div>
                                    <div class="w-4 h-8 bg-gray-400 rounded-full border-2 border-black transform rotate-12"></div>
                                    <div class="w-4 h-8 bg-gray-400 rounded-full border-2 border-black transform -rotate-12"></div>
                                </div>

                                <div>
                                    <div class="border-b-2 border-black/10 pb-4 mb-6">
                                        <h4 class="text-xs uppercase tracking-widest text-gray-500 font-sans font-bold">Focus Area</h4>
                                        <h2 class="text-2xl sm:text-3xl font-hand font-bold text-black mt-1" x-text="structure.children[activeCategory].name"></h2>
                                    </div>

                                    <!-- Sub-items List (Checklist style) -->
                                    <div class="space-y-4">
                                        <!-- If category has children, list them -->
                                        <template x-if="structure.children[activeCategory].children && structure.children[activeCategory].children.length > 0">
                                            <div class="space-y-3">
                                                <template x-for="(subItem, subIndex) in structure.children[activeCategory].children" :key="subIndex">
                                                    <div class="flex items-start gap-3">
                                                        <!-- Sketchy Checkbox -->
                                                        <div class="mt-1 flex-shrink-0 w-5 h-5 border-2 border-black rounded-[4px_10px_5px_8px/8px_5px_10px_4px] flex items-center justify-center bg-white">
                                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                            </svg>
                                                        </div>
                                                        <span class="text-base text-gray-800 font-serif leading-tight" x-text="subItem.name"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>

                                        <!-- If category has no children, show placeholder suggestion note -->
                                        <template x-if="!structure.children[activeCategory].children || structure.children[activeCategory].children.length === 0">
                                            <div class="space-y-4">
                                                <p class="text-base text-gray-700 italic font-serif leading-relaxed">
                                                    This is a core foundational topic for this semester. Focus on understanding the theoretical concepts and completing standard coding exercises.
                                                </p>
                                                <div class="bg-amber-100/60 border border-amber-300 rounded p-4 text-sm font-serif text-amber-900">
                                                    <strong class="font-bold">Tip:</strong> Ask your mentors on the <a href="https://www.cb.specanciens.com/" target="_blank" class="underline hover:text-amber-950 font-bold">Mentors Portal</a> for recommended learning guides and mock assessments.
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="mt-8 pt-6 border-t-2 border-black/10 flex justify-between items-center text-xs text-gray-500 font-sans">
                                    <span>SPECANCIENS IAP</span>
                                    <span class="font-bold">Target Core Topic</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
