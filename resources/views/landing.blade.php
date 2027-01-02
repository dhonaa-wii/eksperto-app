<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>EKSPERTO | Connecting Expertise with Opportunity</title>
        <x-font-preload />
        @vite(['resources/css/landing.css', 'resources/js/landing.js'])
    </head>
    <body class="bg-surface font-body-md text-body-md text-on-surface">
        <header class="fixed top-0 w-full z-50 bg-surface-container-lowest border-b border-outline-variant">
            <div class="h-16 max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop flex items-center justify-between gap-space-md">
                <a class="flex items-center gap-space-sm shrink-0" href="#home">
                    <span class="font-headline-sm text-headline-sm tracking-tight text-primary">EKSPERTO</span>
                </a>
                <nav aria-label="Main navigation" class="hidden lg:flex items-center gap-8 xl:gap-12">
                    <a aria-current="location" class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" href="#home"><span class="nav-label" data-label="Home">Home</span></a>
                    <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" href="#about"><span class="nav-label" data-label="About">About</span></a>
                    <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" href="#opportunities"><span class="nav-label" data-label="Opportunities">Opportunities</span></a>
                    <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" href="#how-it-works"><span class="nav-label" data-label="How It Works">How It Works</span></a>
                    <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" href="#contact"><span class="nav-label" data-label="Contact">Contact</span></a>
                </nav>
                <div class="flex items-center gap-space-md shrink-0">
                    <div class="hidden sm:flex items-center gap-space-sm">
                        <a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-primary hover:bg-surface-container-low hover:text-on-surface transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log In' }}</a>
                        <a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg bg-primary text-on-primary hover:bg-primary-container hover:text-on-primary transition-colors" href="{{ route('register') }}">Create Account</a>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                    </div>
                    <button aria-label="Navigation menu" aria-expanded="false" aria-controls="mobile-menu" class="lg:hidden p-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" type="button">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>
            </div>
            <nav hidden id="mobile-menu" aria-label="Mobile navigation" class="lg:hidden grid gap-4 bg-white p-4">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#opportunities">Opportunities</a>
                <a href="#how-it-works">How It Works</a>
                <a href="#contact">Contact</a>
                <a href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log In' }}</a>
                <a href="{{ route('register') }}">Create Account</a>
            </nav>
        </header>
        <main class="w-full pt-16 bg-surface">
            <div class="flex flex-col w-full">

                <section id="home" class="relative overflow-hidden bg-[#071d32] text-on-primary px-margin md:px-margin-tablet lg:px-margin-desktop py-space-xl lg:py-16 shadow-xl border-b border-[#285d88]/40" style="background: radial-gradient(circle at 75% 20%, rgb(26, 79, 124) 0%, rgb(13, 50, 84) 35%, rgb(6, 28, 49) 85%);">
                    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden">
                        <img alt="" class="w-full h-full object-cover" src="{{ asset('images/landing/hero.svg') }}">
                    </div>
                    <div class="relative z-10 max-w-7xl mx-auto min-h-64 sm:min-h-[400px] flex items-center">
                        <div class="hero-copy max-w-2xl space-y-space-lg">
                            <p class="font-label-sm text-label-sm uppercase tracking-widest text-[#78ebff] font-semibold">CONNECTING EXPERTISE WITH OPPORTUNITY</p>
                            <h1 class="font-display-lg text-display-lg font-bold text-white tracking-tight leading-tight drop-shadow-[0_2px_12px_rgba(0,18,36,0.65)]">Your Skills. Your Opportunity. Your Future.</h1>
                            <p class="font-body-lg text-body-lg text-[#bed9f3] max-w-xl leading-relaxed drop-shadow-[0_1px_4px_rgba(0,0,0,0.5)]">Discover opportunities that match your expertise, connect with employers, and build your professional future with EKSPERTO.</p>
                            <div class="flex flex-wrap items-center gap-space-md pt-space-sm">
                                <a class="px-space-lg tap-target py-2 rounded-xl bg-gradient-to-b from-[#008ba0] to-[#005763] hover:from-[#009cb4] hover:to-[#006674] text-white font-label-lg text-label-lg transition-all shadow-[0_4px_16px_rgba(0,104,116,0.5),inset_0_1px_0_rgba(255,255,255,0.4)] border border-[#3fd1e5]/60" href="#opportunities">Find Opportunities</a>
                                <a class="px-space-lg tap-target py-2 rounded-xl bg-[#0f3b5e]/80 hover:bg-[#164c75] text-[#d6efff] font-label-lg text-label-lg transition-all shadow-[0_3px_12px_rgba(0,0,0,0.3),inset_0_1px_0_rgba(255,255,255,0.2)] border border-[#4387be]/50 backdrop-blur-md" href="#employers">Hire Skilled Workers</a>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="audiences" class="w-full bg-surface-container-low">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop py-space-xl">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg">
                            <div class="bg-surface-container-lowest p-space-lg rounded-lg shadow-sm space-y-space-sm">
                                <span class="material-symbols-outlined text-primary text-[28px]">person_search</span>
                                <h2 class="font-title-md text-title-md text-on-surface">Job Seekers</h2>
                                <p class="font-body-md text-body-md text-on-surface-variant">Discover relevant opportunities and showcase your professional expertise.</p>
                            </div>
                            <div class="bg-surface-container-lowest p-space-lg rounded-lg shadow-sm space-y-space-sm">
                                <span class="material-symbols-outlined text-secondary text-[28px]">handshake</span>
                                <h2 class="font-title-md text-title-md text-on-surface">Individual Employers</h2>
                                <p class="font-body-md text-body-md text-on-surface-variant">Find skilled individuals for employment and service requirements.</p>
                            </div>
                            <div class="bg-surface-container-lowest p-space-lg rounded-lg shadow-sm space-y-space-sm">
                                <span class="material-symbols-outlined text-primary text-[28px]">domain</span>
                                <h2 class="font-title-md text-title-md text-on-surface">Companies and Institutions</h2>
                                <p class="font-body-md text-body-md text-on-surface-variant">Connect with qualified applicants and manage recruitment.</p>
                            </div>
                            <div class="bg-surface-container-lowest p-space-lg rounded-lg shadow-sm space-y-space-sm">
                                <span class="material-symbols-outlined text-tertiary-container text-[28px]">admin_panel_settings</span>
                                <h2 class="font-title-md text-title-md text-on-surface">Employment Administrators</h2>
                                <p class="font-body-md text-body-md text-on-surface-variant">Support organized employment facilitation and monitoring.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="opportunities" class="w-full bg-surface py-8 sm:py-12 lg:py-16">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop space-y-space-xl">
                        <div class="max-w-2xl space-y-space-sm">
                            <h2 class="font-headline-lg text-headline-lg text-on-surface">Discover Opportunities for Your Expertise</h2>
                            <p class="font-body-lg text-body-lg text-on-surface-variant">Explore the different types of employment and skilled-service opportunities available through EKSPERTO.</p>
                        </div>

                        <form id="job-search" class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-space-md items-center">
                            <div class="flex items-center gap-space-sm bg-surface-container-low px-space-md py-2.5 rounded-lg">
                                <span class="material-symbols-outlined text-on-surface-variant text-[20px]">search</span>
                                <input class="w-full bg-transparent font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none" name="keyword" aria-label="Job title or skill" placeholder="Job title or skill" type="text">
                            </div>
                            <div class="flex items-center gap-space-sm bg-surface-container-low px-space-md py-2.5 rounded-lg">
                                <span class="material-symbols-outlined text-on-surface-variant text-[20px]">location_on</span>
                                <input class="w-full bg-transparent font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none" name="location" aria-label="Preferred location" placeholder="Preferred location" type="text">
                            </div>
                            <div class="bg-surface-container-low px-space-md py-2.5 rounded-lg">
                                <select name="category" aria-label="Job category" class="w-full bg-transparent font-body-md text-body-md text-on-surface focus:outline-none">
                                    <option value="">Job category</option>
                                    @foreach (\App\Support\Industries::NAMES as $industry)
                                        <option>{{ $industry }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="bg-surface-container-low px-space-md py-2.5 rounded-lg">
                                <select name="employment" aria-label="Employment type" class="w-full bg-transparent font-body-md text-body-md text-on-surface focus:outline-none">
                                    <option value="">Employment type</option>
                                    <option>Full-time</option>
                                    <option>Part-time</option>
                                    <option>Project-based</option>
                                    <option>Seasonal</option>
                                </select>
                            </div>
                            <button class="w-full text-center tap-target px-space-md py-2 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors" type="submit">Search Opportunities</button>
                        </form>
                        <p id="search-result" role="status">
                        </p>
                        <div class="flex items-center gap-space-sm text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px] text-secondary">info</span>
                            <span class="font-label-md text-label-md">Illustrative job opportunities. Sign in to access actual job postings.</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">

                            <div data-job class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between space-y-space-md">
                                <div class="space-y-space-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                            <span class="material-symbols-outlined">electrical_services</span>
                                        </span>
                                        <span class="px-space-sm py-space-xs rounded-full bg-surface-container-low text-secondary font-label-sm text-label-sm">Part-time</span>
                                    </div>
                                    <h3 class="font-title-md text-title-md text-on-surface">Electrical Technician</h3>
                                    <p class="font-label-md text-label-md text-on-surface-variant">{{ \App\Support\Industries::NAMES['repair'] }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Skills: Electrical installation, wiring, troubleshooting.</p>
                                </div>
                                <div class="space-y-space-sm pt-space-sm bg-surface-container-low/50 p-space-sm rounded-lg">
                                    <div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">location_on</span> San Fernando</span>
                                        <span>Rate to be confirmed</span>
                                    </div>
                                    <a class="block w-full text-center py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log in to View' }}</a>
                                </div>
                            </div>

                            <div data-job class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between space-y-space-md">
                                <div class="space-y-space-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                            <span class="material-symbols-outlined">computer</span>
                                        </span>
                                        <span class="px-space-sm py-space-xs rounded-full bg-surface-container-low text-secondary font-label-sm text-label-sm">Project-based</span>
                                    </div>
                                    <h3 class="font-title-md text-title-md text-on-surface">Computer Technician</h3>
                                    <p class="font-label-md text-label-md text-on-surface-variant">{{ \App\Support\Industries::NAMES['technology'] }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Skills: Computer maintenance, networking, hardware repair.</p>
                                </div>
                                <div class="space-y-space-sm pt-space-sm bg-surface-container-low/50 p-space-sm rounded-lg">
                                    <div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">location_on</span> Angeles City</span>
                                        <span>Rate to be confirmed</span>
                                    </div>
                                    <a class="block w-full text-center py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log in to View' }}</a>
                                </div>
                            </div>

                            <div data-job class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between space-y-space-md">
                                <div class="space-y-space-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                            <span class="material-symbols-outlined">carpenter</span>
                                        </span>
                                        <span class="px-space-sm py-space-xs rounded-full bg-surface-container-low text-secondary font-label-sm text-label-sm">Project-based</span>
                                    </div>
                                    <h3 class="font-title-md text-title-md text-on-surface">Carpenter</h3>
                                    <p class="font-label-md text-label-md text-on-surface-variant">{{ \App\Support\Industries::NAMES['construction'] }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Skills: Carpentry, woodworking, construction.</p>
                                </div>
                                <div class="space-y-space-sm pt-space-sm bg-surface-container-low/50 p-space-sm rounded-lg">
                                    <div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">location_on</span> Mabalacat</span>
                                        <span>Rate to be confirmed</span>
                                    </div>
                                    <a class="block w-full text-center py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log in to View' }}</a>
                                </div>
                            </div>

                            <div data-job class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between space-y-space-md">
                                <div class="space-y-space-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
                                            <span class="material-symbols-outlined">agriculture</span>
                                        </span>
                                        <span class="px-space-sm py-space-xs rounded-full bg-surface-container-low text-secondary font-label-sm text-label-sm">Seasonal</span>
                                    </div>
                                    <h3 class="font-title-md text-title-md text-on-surface">Agricultural Worker</h3>
                                    <p class="font-label-md text-label-md text-on-surface-variant">{{ \App\Support\Industries::NAMES['agriculture'] }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Skills: Agricultural operations, equipment handling.</p>
                                </div>
                                <div class="space-y-space-sm pt-space-sm bg-surface-container-low/50 p-space-sm rounded-lg">
                                    <div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">location_on</span> Mexico, Pampanga</span>
                                        <span>Rate to be confirmed</span>
                                    </div>
                                    <a class="block w-full text-center py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log in to View' }}</a>
                                </div>
                            </div>

                            <div data-job class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between space-y-space-md">
                                <div class="space-y-space-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                            <span class="material-symbols-outlined">assignment</span>
                                        </span>
                                        <span class="px-space-sm py-space-xs rounded-full bg-surface-container-low text-secondary font-label-sm text-label-sm">Full-time</span>
                                    </div>
                                    <h3 class="font-title-md text-title-md text-on-surface">Administrative Assistant</h3>
                                    <p class="font-label-md text-label-md text-on-surface-variant">{{ \App\Support\Industries::NAMES['professional'] }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Skills: Documentation, communication, office administration.</p>
                                </div>
                                <div class="space-y-space-sm pt-space-sm bg-surface-container-low/50 p-space-sm rounded-lg">
                                    <div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">location_on</span> San Fernando</span>
                                        <span>Rate to be confirmed</span>
                                    </div>
                                    <a class="block w-full text-center py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log in to View' }}</a>
                                </div>
                            </div>

                            <div data-job class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between space-y-space-md">
                                <div class="space-y-space-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                            <span class="material-symbols-outlined">support_agent</span>
                                        </span>
                                        <span class="px-space-sm py-space-xs rounded-full bg-surface-container-low text-secondary font-label-sm text-label-sm">Full-time</span>
                                    </div>
                                    <h3 class="font-title-md text-title-md text-on-surface">IT Support Specialist</h3>
                                    <p class="font-label-md text-label-md text-on-surface-variant">{{ \App\Support\Industries::NAMES['technology'] }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Skills: Technical support, troubleshooting, system maintenance.</p>
                                </div>
                                <div class="space-y-space-sm pt-space-sm bg-surface-container-low/50 p-space-sm rounded-lg">
                                    <div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">location_on</span> Angeles City</span>
                                        <span>Rate to be confirmed</span>
                                    </div>
                                    <a class="block w-full text-center py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log in to View' }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="text-center pt-space-md">
                            <a class="inline-flex items-center gap-space-sm px-space-lg tap-target py-2 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors" href="#opportunities">
                                <span>Explore More Opportunities</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </section>

                <section id="industries" class="w-full bg-surface-container-low py-8 sm:py-12 lg:py-16">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop space-y-space-xl">
                        <div class="max-w-2xl space-y-space-sm">
                            <h2 class="font-headline-lg text-headline-lg text-on-surface">Expertise Across Different Industries</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
                            @foreach (\App\Support\Industries::NAMES as $key => $industry)
                                <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm space-y-space-sm">
                                    <h3 class="flex items-center gap-space-sm font-title-md text-title-md text-on-surface">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-surface-container text-primary"><x-industry-icon :industry="$key" /></span>
                                        {{ $industry }}
                                    </h3>
                                    @if (\App\Support\Industries::TASKS[$key])
                                        <p class="font-body-md text-body-md text-on-surface-variant">{{ implode(', ', \App\Support\Industries::TASKS[$key]) }}</p>
                                    @endif
                                    <a class="inline-flex items-center gap-1 font-label-lg text-label-lg text-secondary hover:text-primary transition-colors" href="#opportunities">Explore <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section id="about" class="w-full bg-surface-container-lowest py-8 sm:py-12 lg:py-16">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
                            <div class="lg:col-span-6">
                                <img class="w-full h-48 sm:h-72 lg:h-[380px] object-cover rounded-xl shadow-md" alt="" loading="lazy" src="{{ asset('images/landing/industry.jpg') }}">
                            </div>
                            <div class="lg:col-span-6 space-y-space-md">
                                <p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary">ABOUT EKSPERTO</p>
                                <h2 class="font-headline-lg text-headline-lg text-on-surface">Bridging Expertise and Employment Opportunities</h2>
                                <p class="font-body-lg text-body-lg text-on-surface-variant">EKSPERTO is a digital employment and skilled-service platform that connects individuals with opportunities based on their skills, qualifications, experience, and professional interests. It provides job seekers with a space to showcase their expertise and accomplishments while helping employers discover suitable applicants for their workforce needs. Through intelligent matching and organized employment processes, EKSPERTO makes finding opportunities and skilled professionals more accessible and efficient.</p>
                                <div class="pt-space-sm">
                                    <a class="inline-flex items-center gap-space-sm px-space-lg tap-target py-2 rounded-lg bg-surface-container text-primary font-label-lg text-label-lg hover:bg-surface-container-high transition-colors" href="#about">
                                        <span>Learn More</span>
                                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="matching" class="w-full bg-primary text-on-primary py-8 sm:py-12 lg:py-16">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop space-y-space-xl">
                        <div class="max-w-3xl space-y-space-sm">
                            <h2 class="font-headline-lg text-headline-lg text-on-primary">Discover Opportunities That Match Your Expertise</h2>
                            <p class="font-body-lg text-body-lg text-inverse-on-surface">EKSPERTO combines compatibility filtering and intelligent skills matching to recommend relevant opportunities based on professional qualifications, work experience, and job preferences.</p>
                        </div>

                        <div class="bg-primary-container p-space-lg rounded-xl">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-space-md items-center">
                                <div class="bg-primary p-space-md rounded-lg text-center space-y-space-xs">
                                    <span class="material-symbols-outlined text-secondary-fixed text-[28px]">badge</span>
                                    <p class="font-title-md text-title-md text-on-primary">Professional Profile</p>
                                </div>
                                <div class="bg-primary p-space-md rounded-lg text-center space-y-space-xs">
                                    <span class="material-symbols-outlined text-secondary-fixed text-[28px]">filter_alt</span>
                                    <p class="font-title-md text-title-md text-on-primary">Compatibility Filtering</p>
                                </div>
                                <div class="bg-primary p-space-md rounded-lg text-center space-y-space-xs">
                                    <span class="material-symbols-outlined text-secondary-fixed text-[28px]">hub</span>
                                    <p class="font-title-md text-title-md text-on-primary">Semantic Matching</p>
                                </div>
                                <div class="bg-primary p-space-md rounded-lg text-center space-y-space-xs">
                                    <span class="material-symbols-outlined text-secondary-fixed text-[28px]">work_outline</span>
                                    <p class="font-title-md text-title-md text-on-primary">Relevant Opportunities</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg">
                            <div class="flex items-start gap-space-sm">
                                <span class="material-symbols-outlined text-secondary-fixed shrink-0">check_circle</span>
                                <p class="font-body-md text-body-md text-on-primary">Discover relevant employment opportunities</p>
                            </div>
                            <div class="flex items-start gap-space-sm">
                                <span class="material-symbols-outlined text-secondary-fixed shrink-0">check_circle</span>
                                <p class="font-body-md text-body-md text-on-primary">Reduce unnecessary job searching</p>
                            </div>
                            <div class="flex items-start gap-space-sm">
                                <span class="material-symbols-outlined text-secondary-fixed shrink-0">check_circle</span>
                                <p class="font-body-md text-body-md text-on-primary">Connect with suitable employers</p>
                            </div>
                            <div class="flex items-start gap-space-sm">
                                <span class="material-symbols-outlined text-secondary-fixed shrink-0">check_circle</span>
                                <p class="font-body-md text-body-md text-on-primary">Support informed hiring decisions</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="how-it-works" class="w-full bg-surface py-8 sm:py-12 lg:py-16">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop space-y-space-xl">
                        <div class="text-center max-w-2xl mx-auto">
                            <h2 class="font-headline-lg text-headline-lg text-on-surface">Your Next Step Starts Here</h2>
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-xl">

                            <div class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm space-y-space-lg">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-headline-sm text-headline-sm text-primary">For Job Seekers</h3>
                                    <span class="material-symbols-outlined text-primary">person</span>
                                </div>
                                <div class="space-y-space-md">
                                    <div class="flex items-start gap-space-md">
                                        <span class="font-label-lg text-label-lg text-secondary shrink-0">01</span>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface">Create Your Account</h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant">Register your personal profile and verify your account details.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-space-md">
                                        <span class="font-label-lg text-label-lg text-secondary shrink-0">02</span>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface">Showcase Your Expertise</h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant">Add your skills, work history, certifications, and completed projects.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-space-md">
                                        <span class="font-label-lg text-label-lg text-secondary shrink-0">03</span>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface">Discover and Apply</h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant">Browse matched opportunities and submit applications directly.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-space-md">
                                        <span class="font-label-lg text-label-lg text-secondary shrink-0">04</span>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface">Get Hired</h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant">Confirm transparent job orders and begin your assignment.</p>
                                        </div>
                                    </div>
                                </div>
                                <a class="inline-block px-space-lg tap-target py-2 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors" href="#opportunities">Find Opportunities</a>
                            </div>

                            <div class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm space-y-space-lg">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-headline-sm text-headline-sm text-secondary" id="employers">For Employers</h3>
                                    <span class="material-symbols-outlined text-secondary">business</span>
                                </div>
                                <div class="space-y-space-md">
                                    <div class="flex items-start gap-space-md">
                                        <span class="font-label-lg text-label-lg text-primary shrink-0">01</span>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface">Create Your Account</h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant">Register as an individual employer, company, or institution.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-space-md">
                                        <span class="font-label-lg text-label-lg text-primary shrink-0">02</span>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface">Post an Opportunity</h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant">Define required skills, schedules, and clear compensation terms.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-space-md">
                                        <span class="font-label-lg text-label-lg text-primary shrink-0">03</span>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface">Review Applicants</h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant">Evaluate qualified candidates and verified work portfolios.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-space-md">
                                        <span class="font-label-lg text-label-lg text-primary shrink-0">04</span>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface">Hire and Manage</h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant">Finalize agreements and oversee project completion.</p>
                                        </div>
                                    </div>
                                </div>
                                <a class="inline-block px-space-lg tap-target py-2 rounded-lg bg-surface-container text-primary font-label-lg text-label-lg hover:bg-surface-container-high transition-colors" href="#employers">Hire Skilled Workers</a>
                            </div>
                        </div>
                    </div>
                </section>



                <section id="workplace-safety" class="w-full bg-surface-container-lowest py-8 sm:py-12 lg:py-16">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop space-y-space-xl">
                        <h2 class="font-headline-lg text-headline-lg text-on-surface">Built for Trust and Professionalism</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg">
                            <div class="bg-surface-container-low p-space-lg rounded-xl space-y-space-sm">
                                <span class="material-symbols-outlined text-tertiary-container text-[28px]">verified_user</span>
                                <h3 class="font-title-md text-title-md text-on-surface">Account Verification</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant">Support identity and organization verification to strengthen platform accountability.</p>
                            </div>
                            <div class="bg-surface-container-low p-space-lg rounded-xl space-y-space-sm">
                                <span class="material-symbols-outlined text-secondary text-[28px]">folder_shared</span>
                                <h3 class="font-title-md text-title-md text-on-surface">Professional Portfolios</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant">Allow workers to showcase their qualifications, experience, and previous accomplishments.</p>
                            </div>
                            <div class="bg-surface-container-low p-space-lg rounded-xl space-y-space-sm">
                                <span class="material-symbols-outlined text-primary text-[28px]">description</span>
                                <h3 class="font-title-md text-title-md text-on-surface">Transparent Job Orders</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant">Provide clear documentation of agreed employment terms, duties, schedules, and compensation.</p>
                            </div>
                            <div class="bg-surface-container-low p-space-lg rounded-xl space-y-space-sm">
                                <span class="material-symbols-outlined text-tertiary-container text-[28px]">health_and_safety</span>
                                <h3 class="font-title-md text-title-md text-on-surface">Ratings and Workplace Safety</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant">Encourage responsible employment practices through feedback and workplace safety awareness.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="community" class="w-full bg-surface-container-low py-8 sm:py-12 lg:py-16">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
                            <div class="lg:col-span-6 space-y-space-md">
                                <h2 class="font-headline-lg text-headline-lg text-on-surface">Connecting Communities. Strengthening the Workforce.</h2>
                                <p class="font-body-lg text-body-lg text-on-surface-variant">EKSPERTO supports employment facilitation by connecting skilled individuals and employers through an organized digital platform. By making professional qualifications, employment opportunities, and hiring processes more accessible, the platform aims to support workforce development and stronger connections between communities and industries.</p>
                                <ul class="space-y-space-sm pt-space-sm">
                                    <li class="flex items-center gap-space-sm font-body-md text-body-md text-on-surface">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span> Accessible employment opportunities</li>
                                    <li class="flex items-center gap-space-sm font-body-md text-body-md text-on-surface">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span> Professional development</li>
                                    <li class="flex items-center gap-space-sm font-body-md text-body-md text-on-surface">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span> Organized employment processes</li>
                                    <li class="flex items-center gap-space-sm font-body-md text-body-md text-on-surface">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span> Community and industry connections</li>
                                    <li class="flex items-center gap-space-sm font-body-md text-body-md text-on-surface">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span> Employment monitoring and facilitation</li>
                                </ul>
                            </div>
                            <div class="lg:col-span-6">
                                <img class="w-full h-48 sm:h-72 lg:h-[380px] object-cover rounded-xl shadow-md" alt="" loading="lazy" src="{{ asset('images/landing/community.jpg') }}">
                            </div>
                        </div>
                    </div>
                </section>

                <section id="faq" class="w-full bg-surface-container-lowest py-8 sm:py-12 lg:py-16">
                    <div class="max-w-4xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop space-y-space-xl">
                        <h2 class="font-headline-lg text-headline-lg text-on-surface text-center">Frequently Asked Questions</h2>
                        <div class="space-y-space-sm" id="faq-accordion">
                            <div class="bg-surface-container-low rounded-xl overflow-hidden">
                                <button aria-expanded="false" class="faq-toggle w-full flex items-center justify-between p-space-md text-left font-title-md text-title-md text-on-surface" type="button">
                                    <span>Who can use EKSPERTO?</span>
                                    <span class="material-symbols-outlined transition-transform">expand_more</span>
                                </button>
                                <div class="faq-content hidden px-space-md pb-space-md font-body-md text-body-md text-on-surface-variant">
                                    EKSPERTO is designed for job seekers, skilled workers, individual employers, companies, institutions, and employment administrators.
                                </div>
                            </div>
                            <div class="bg-surface-container-low rounded-xl overflow-hidden">
                                <button aria-expanded="false" class="faq-toggle w-full flex items-center justify-between p-space-md text-left font-title-md text-title-md text-on-surface" type="button">
                                    <span>Can I view job offers without creating an account?</span>
                                    <span class="material-symbols-outlined transition-transform">expand_more</span>
                                </button>
                                <div class="faq-content hidden px-space-md pb-space-md font-body-md text-body-md text-on-surface-variant">
                                    Visitors can browse illustrative job previews on the public site. Signing in is required to view full job postings and apply.
                                </div>
                            </div>
                            <div class="bg-surface-container-low rounded-xl overflow-hidden">
                                <button aria-expanded="false" class="faq-toggle w-full flex items-center justify-between p-space-md text-left font-title-md text-title-md text-on-surface" type="button">
                                    <span>How are job opportunities recommended?</span>
                                    <span class="material-symbols-outlined transition-transform">expand_more</span>
                                </button>
                                <div class="faq-content hidden px-space-md pb-space-md font-body-md text-body-md text-on-surface-variant">
                                    EKSPERTO combines compatibility filtering and semantic skills matching based on your qualifications, work experience, and preferences.
                                </div>
                            </div>
                            <div class="bg-surface-container-low rounded-xl overflow-hidden">
                                <button aria-expanded="false" class="faq-toggle w-full flex items-center justify-between p-space-md text-left font-title-md text-title-md text-on-surface" type="button">
                                    <span>Can individuals hire skilled workers?</span>
                                    <span class="material-symbols-outlined transition-transform">expand_more</span>
                                </button>
                                <div class="faq-content hidden px-space-md pb-space-md font-body-md text-body-md text-on-surface-variant">
                                    Yes. Individual employers can register to post service requirements, review qualified workers, and issue transparent job orders.
                                </div>
                            </div>
                            <div class="bg-surface-container-low rounded-xl overflow-hidden">
                                <button aria-expanded="false" class="faq-toggle w-full flex items-center justify-between p-space-md text-left font-title-md text-title-md text-on-surface" type="button">
                                    <span>Do companies and institutions need verification?</span>
                                    <span class="material-symbols-outlined transition-transform">expand_more</span>
                                </button>
                                <div class="faq-content hidden px-space-md pb-space-md font-body-md text-body-md text-on-surface-variant">
                                    Yes. Organization verification strengthens platform accountability and ensures a trustworthy environment for all users.
                                </div>
                            </div>
                            <div class="bg-surface-container-low rounded-xl overflow-hidden">
                                <button aria-expanded="false" class="faq-toggle w-full flex items-center justify-between p-space-md text-left font-title-md text-title-md text-on-surface" type="button">
                                    <span>Are interviews conducted through EKSPERTO?</span>
                                    <span class="material-symbols-outlined transition-transform">expand_more</span>
                                </button>
                                <div class="faq-content hidden px-space-md pb-space-md font-body-md text-body-md text-on-surface-variant">
                                    Employers can coordinate interview schedules and communicate directly with applicants through the platform's organized workflow.
                                </div>
                            </div>
                            <div class="bg-surface-container-low rounded-xl overflow-hidden">
                                <button aria-expanded="false" class="faq-toggle w-full flex items-center justify-between p-space-md text-left font-title-md text-title-md text-on-surface" type="button">
                                    <span>Can visitors view completed projects?</span>
                                    <span class="material-symbols-outlined transition-transform">expand_more</span>
                                </button>
                                <div class="faq-content hidden px-space-md pb-space-md font-body-md text-body-md text-on-surface-variant">
                                    Yes. Public completed projects are accessible to showcase real skills and visible accomplishments across industries.
                                </div>
                            </div>
                            <div class="bg-surface-container-low rounded-xl overflow-hidden">
                                <button aria-expanded="false" class="faq-toggle w-full flex items-center justify-between p-space-md text-left font-title-md text-title-md text-on-surface" type="button">
                                    <span>Does EKSPERTO automatically select applicants?</span>
                                    <span class="material-symbols-outlined transition-transform">expand_more</span>
                                </button>
                                <div class="faq-content hidden px-space-md pb-space-md font-body-md text-body-md text-on-surface-variant">
                                    No. EKSPERTO provides intelligent recommendations to support informed hiring decisions, while employers make the final selection.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="get-started" class="w-full bg-primary text-on-primary py-8 sm:py-12 lg:py-16 relative overflow-hidden">
                    <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop relative z-10 text-center space-y-space-lg">
                        <h2 class="font-display-sm text-display-sm text-on-primary">Build Your Future with EKSPERTO</h2>
                        <p class="font-body-lg text-body-lg text-inverse-on-surface max-w-2xl mx-auto">Whether you are looking for your next opportunity or searching for skilled individuals, EKSPERTO brings expertise and employment together.</p>
                        <div class="flex flex-wrap justify-center gap-space-md">
                            <a class="px-space-xl tap-target py-2 rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg hover:bg-surface-container transition-colors" href="{{ route('register') }}">Create an Account</a>
                            <a class="px-space-xl tap-target py-2 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-secondary transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log In' }}</a>
                        </div>
                        <div class="flex flex-wrap justify-center gap-space-lg pt-space-md font-label-md text-label-md text-primary-fixed">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[18px]">person</span> Personal</span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[18px]">business</span> Company</span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[18px]">account_balance</span> Institution</span>
                        </div>
                    </div>
                </section>

            </div>
        </main>
        <footer id="contact" class="w-full bg-primary text-on-primary py-space-xl">
            <div class="max-w-7xl mx-auto px-margin md:px-margin-tablet lg:px-margin-desktop">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-xl pb-space-xl">
                    <div class="space-y-space-md">
                        <div class="flex items-center gap-space-sm">
                            <span class="font-headline-sm text-headline-sm tracking-tight text-on-primary">EKSPERTO</span>
                        </div>
                        <p class="font-body-md text-body-md text-inverse-on-surface">A trusted digital ecosystem for skilled Philippine workers, service specialists, and enterprise clients.</p>
                        <p class="font-label-lg text-label-lg text-primary-fixed">Connecting Expertise with Opportunity.</p>
                    </div>
                    <div class="space-y-space-sm">
                        <h3 class="font-title-md text-title-md text-on-primary">Explore</h3>
                        <ul class="space-y-space-xs">
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="#home">Home</a>
                            </li>
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="#about">About</a>
                            </li>
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="#opportunities">Opportunities</a>
                            </li>
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="#how-it-works">How It Works</a>
                            </li>
                        </ul>
                    </div>
                    <div class="space-y-space-sm">
                        <h3 class="font-title-md text-title-md text-on-primary">Account</h3>
                        <ul class="space-y-space-xs">
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="{{ route('register') }}">Create Account</a>
                            </li>
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="{{ route(auth()->check() ? 'account' : 'login') }}">{{ auth()->check() ? 'My account' : 'Log In' }}</a>
                            </li>
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="{{ route('password.request') }}">Forgot Password</a>
                            </li>
                        </ul>
                    </div>
                    <div class="space-y-space-sm">
                        <h3 class="font-title-md text-title-md text-on-primary">Information</h3>
                        <ul class="space-y-space-xs">
                            <li>
                                <button class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" type="button" data-preview="terms-of-use">Terms of Use</button>
                            </li>
                            <li>
                                <button class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" type="button" data-preview="privacy-policy">Privacy Policy</button>
                            </li>
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="#workplace-safety">Workplace Safety</a>
                            </li>
                            <li>
                                <a class="font-body-md text-body-md text-inverse-on-surface hover:text-on-primary transition-colors" href="#contact">Contact Us</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="pt-space-lg border-t border-primary-container text-center font-body-sm text-body-sm text-inverse-on-surface">© 2026 EKSPERTO. All rights reserved.</div>
            </div>
        </footer>

        <dialog id="preview-dialog" aria-labelledby="preview-title" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-xl bg-white p-4 sm:p-6 backdrop:bg-black/50">
            <h2 id="preview-title" class="font-title-md text-title-md">
            </h2>
            <p class="my-4">This feature is not available in the landing page preview.</p>
            <form method="dialog">
                <button class="rounded-lg bg-primary px-4 py-2 text-white">Close</button>
            </form>
        </dialog>
    </body>
</html>
