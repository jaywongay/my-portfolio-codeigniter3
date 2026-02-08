<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Althea Dela Cruz - Portfolio</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#60a5fa',
                        primaryDark: '#3b82f6',
                    }
                }
            }
        }
    </script>
    
    <!-- Custom CSS -->
    <style>
        html {
            scroll-behavior: smooth;
        }
        
        body {
            background-color: #0a192f;
            color: #f1f5f9;
        }
        
        .section-padding {
            padding-top: 5rem;
            padding-bottom: 5rem;
        }
        
        @media (min-width: 1024px) {
            .section-padding {
                padding-top: 6rem;
                padding-bottom: 6rem;
            }
        }
        
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background-color: #60a5fa;
            padding: 0.625rem 1.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        }
        
        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            border: 1px solid #475569;
            padding: 0.625rem 1.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #f1f5f9;
            transition: all 0.3s;
        }
        
        .btn-outline:hover {
            border-color: #60a5fa;
            color: #60a5fa;
            background-color: rgba(96, 165, 250, 0.05);
        }
        
        .nav-link {
            position: relative;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            color: #e2e8f0;
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: #60a5fa;
        }
        
        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -4px;
            height: 2px;
            width: 0;
            background-color: #60a5fa;
            transition: width 0.3s;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .shadow-soft {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <header class="fixed inset-x-0 top-0 z-40 transition" id="navbar">
        <nav class="mx-auto flex max-w-6xl items-center justify-center px-4 py-3 lg:py-4">
            <div class="hidden items-center gap-10 lg:flex">
                <a href="#home" class="nav-link">Home</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#projects" class="nav-link">Projects</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>
            
            <!-- Mobile menu button -->
            <button class="inline-flex items-center justify-center rounded-full border border-slate-700 bg-slate-900/60 p-2 text-slate-200 hover:border-primary hover:text-primary lg:hidden" id="mobile-menu-btn">
                <span class="sr-only">Toggle navigation</span>
                <div class="flex flex-col gap-1.5">
                    <span class="h-0.5 w-5 rounded-full bg-current"></span>
                    <span class="h-0.5 w-4 rounded-full bg-current"></span>
                    <span class="h-0.5 w-5 rounded-full bg-current"></span>
                </div>
            </button>
        </nav>
        
        <!-- Mobile menu -->
        <div class="border-t border-slate-800/80 bg-slate-950/95 backdrop-blur-md lg:hidden hidden" id="mobile-menu">
            <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-2 pb-4">
                <a href="#home" class="nav-link py-2 text-left">Home</a>
                <a href="#about" class="nav-link py-2 text-left">About</a>
                <a href="#projects" class="nav-link py-2 text-left">Projects</a>
                <a href="#contact" class="nav-link py-2 text-left">Contact</a>
            </div>
        </div>
    </header>

    <main class="pt-20 lg:pt-24">
        <!-- Home Section -->
        <section id="home" class="section-padding">
            <div class="mx-auto flex max-w-6xl flex-col items-center gap-10 px-4 lg:flex-row lg:items-center">
                <div class="flex-1 space-y-5 lg:space-y-6 self-start text-left">
                    <p class="text-[11px] uppercase tracking-[0.35em] text-sky-300/80">
                        Designer &amp; Developer
                    </p>
                    <h1 class="text-4xl font-semibold leading-tight tracking-tight text-slate-100 sm:text-5xl lg:text-6xl">
                        Hi, I'm 
                        <span class="bg-gradient-to-r from-purple-400 via-fuchsia-500 to-pink-500 bg-clip-text text-transparent">
                            Althea
                        </span>.
                    </h1>
                    <p class="max-w-xl text-xs sm:text-sm uppercase tracking-[0.3em] text-sky-300/80">
                        Designer &amp; Developer
                    </p>
                    <p class="max-w-xl text-sm text-slate-300 sm:text-base">
                        Every great interface starts with a simple question: "How can this be easier?" I'm a UI/UX designer and developer who loves solving these puzzles turning complex problems into clean, elegant solutions. Whether it's sketching wireframes or writing React components, I'm all about creating experiences that feel effortless.
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#projects" class="btn-primary">
                            View my projects
                            <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                        <a href="#contact" class="btn-outline">
                            Let's connect
                        </a>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <span class="text-xs font-medium uppercase tracking-[0.2em] text-slate-400">
                            Find me on
                        </span>
                        <div class="flex items-center gap-3">
                            <a href="https://github.com/jaywongay" target="_blank" rel="noreferrer" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-700 bg-slate-900/70 text-slate-200 transition hover:border-primary hover:text-primary">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                            </a>
                            <a href="https://www.linkedin.com/in/althea-dela-cruz-6592a43a8/" target="_blank" rel="noreferrer" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-700 bg-slate-900/70 text-slate-200 transition hover:border-primary hover:text-primary">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="flex flex-1 items-center justify-center lg:justify-end">
                    <div class="relative h-64 w-64 sm:h-72 sm:w-72">
                        <div class="absolute inset-[-12px] rounded-full bg-gradient-to-tr from-purple-500 via-fuchsia-500 to-pink-500 opacity-70 blur-3xl"></div>
                        <div class="relative h-full w-full overflow-hidden rounded-full border-4 border-slate-800 bg-slate-900 shadow-soft">
                            <img src="/portfolio/assets/images/althea-headshot.png" alt="Althea dela Cruz" class="h-full w-full object-cover">
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="section-padding">
            <div class="mx-auto max-w-6xl px-4">
                <div class="mb-10 text-center">
                    <p class="text-[11px] uppercase tracking-[0.35em] text-sky-300/80">
                        About Me
                    </p>
                    <h2 class="mt-3 text-2xl font-semibold text-slate-50 sm:text-3xl">
                        Shaping digital experiences that resonate.
                    </h2>
                </div>

                <div class="grid gap-10 md:grid-cols-[minmax(0,3.5fr)_minmax(0,2.5fr)] md:items-center">
                    <div class="space-y-6">
                        <p class="text-sm text-slate-300 sm:text-[15px]">
                            I'm Althea, a fourth-year IT student who gets genuinely excited about perfectly aligned grids and smooth user flows. My journey in tech started with curiosity about how things work, and evolved into a passion for making them work beautifully. I bridge the gap between design and development—wireframing interfaces in Figma one moment, bringing them to life with React the next.
                        </p>
                        <p class="text-sm text-slate-300 sm:text-[15px]">
                            Whether I'm mapping user journeys or debugging TypeScript, I'm driven by one goal: creating digital experiences that feel effortless and look stunning.
                        </p>

                        <div class="mt-4 space-y-5">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-sky-300/80">
                                    Design Skills
                                </p>
                                <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-3">
                                    <?php 
                                    $designSkills = [
                                        "User Interface Design",
                                        "Wireframing & Prototyping",
                                        "User Flow Mapping",
                                        "Information Architecture",
                                        "Usability Testing",
                                        "User Research",
                                    ];
                                    foreach ($designSkills as $skill): ?>
                                        <div class="rounded-full border border-slate-700/70 bg-slate-900/60 px-3 py-2 text-center text-[11px] font-medium text-slate-200 transition hover:border-sky-400/80 hover:bg-slate-800/80 hover:text-sky-100">
                                            <?php echo $skill; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-sky-300/80">
                                    Development Skills
                                </p>
                                <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-3">
                                    <?php 
                                    $devSkills = [
                                        "React & TypeScript",
                                        "Responsive Design",
                                        "REST APIs & Integration",
                                        "Component Architecture",
                                        "Git & Version Control",
                                        "Performance Optimization",
                                    ];
                                    foreach ($devSkills as $skill): ?>
                                        <div class="rounded-full border border-slate-700/70 bg-slate-900/60 px-3 py-2 text-center text-[11px] font-medium text-slate-200 transition hover:border-sky-400/80 hover:bg-slate-800/80 hover:text-sky-100">
                                            <?php echo $skill; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-center">
                        <div class="relative h-44 w-44 sm:h-56 sm:w-56">
                            <div class="absolute inset-[-18px] rounded-3xl bg-gradient-to-tr from-purple-500 via-sky-500 to-pink-500 opacity-60 blur-3xl"></div>
                            <div class="relative flex h-full w-full flex-col items-center justify-center overflow-hidden rounded-3xl border border-slate-700/70 bg-slate-900/90 shadow-soft">
                                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(15,23,42,0.15),_transparent_55%),radial-gradient(circle_at_bottom,_rgba(15,23,42,0.7),_rgba(15,23,42,0.95))]"></div>
                                <span class="relative text-[11px] uppercase tracking-[0.35em] text-slate-300/80">
                                    Design
                                </span>
                                <span class="relative mt-1 text-xs font-semibold text-slate-50">
                                    ×
                                </span>
                                <span class="relative mt-1 text-[11px] uppercase tracking-[0.35em] text-slate-300/80">
                                    Code
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="section-padding">
            <div class="mx-auto max-w-6xl px-4">
                <div class="mb-10 text-center">
                    <p class="text-[11px] uppercase tracking-[0.35em] text-sky-300/80">
                        Academic Projects
                    </p>
                    <h2 class="mt-3 text-2xl font-semibold text-slate-50 sm:text-3xl">
                        Building solutions through design and code.
                    </h2>
                    <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-[15px]">
                        These projects represent my growth as a designer and developer—from initial wireframes to fully functional applications. Each one taught me something new about user experience, clean code, and the importance of attention to detail.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <?php 
                    $projects = [
                        [
                            'id' => 'weather-proxy-api',
                            'title' => 'Weather Proxy API',
                            'subtitle' => 'Full-Stack Weather Application',
                            'description' => 'Enterprise-grade weather application featuring debounced city search, real-time data from OpenWeatherMap API, and a polished, responsive interface. Built with a focus on performance and user experience.',
                            'gradient' => 'from-blue-900 via-indigo-800 to-purple-800',
                            'tags' => ['React', 'TypeScript', 'NestJS', 'TypeORM', 'OpenWeatherMap API', 'REST API'],
                            'href' => 'https://github.com/raymond-dev01/Activity-4.git',
                            'linkType' => 'github',
                            'ariaLabel' => 'View Weather Proxy API on GitHub',
                        ],
                        [
                            'id' => 'notes-application',
                            'title' => 'Notes Application',
                            'subtitle' => 'Secure Personal Notes Manager',
                            'description' => 'Full-stack notes management system with authentication, intuitive CRUD operations, and seamless cross-device experience. Designed with user privacy and ease-of-use as top priorities.',
                            'gradient' => 'from-rose-900 via-red-800/90 to-orange-600',
                            'tags' => ['React', 'NestJS', 'SQLite', 'TypeORM', 'TypeScript', 'CSS'],
                            'href' => 'https://github.com/jaywongay/Activity-2.git',
                            'linkType' => 'github',
                            'ariaLabel' => 'View Notes Application on GitHub',
                        ],
                        [
                            'id' => 'extension-service-portal',
                            'title' => 'Extension Service Portal',
                            'subtitle' => 'Campus Activity Hub (Capstone Project)',
                            'description' => 'Centralized web platform connecting faculty and students to showcase campus extension activities and events. Integrated with eTracker system and built with scalable cloud infrastructure.',
                            'gradient' => 'from-teal-700 via-cyan-700 to-cyan-900',
                            'tags' => ['HTML5 & CSS3', 'JavaScript', 'PHP', 'MySQL', 'AWS RDS', 'Responsive Design'],
                            'href' => 'https://etracker-portal.me/portal/home/home.html',
                            'linkType' => 'live',
                            'ariaLabel' => 'View Extension Service Portal live site',
                        ],
                    ];
                    
                    foreach ($projects as $index => $project): ?>
                        <a href="<?php echo $project['href']; ?>" target="_blank" rel="noopener noreferrer" class="group relative flex max-w-[350px] flex-col overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04] shadow-lg transition-all duration-300 ease-out hover:scale-[1.02] hover:shadow-[0_20px_40px_rgba(0,0,0,0.3)] md:max-w-none">
                            <!-- Browser mockup header -->
                            <div class="relative flex h-36 flex-shrink-0 flex-col overflow-hidden sm:h-40">
                                <div class="absolute inset-0 bg-gradient-to-br <?php echo $project['gradient']; ?>"></div>
                                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_transparent_30%,rgba(0,0,0,0.4)_100%)]"></div>
                                <div class="absolute top-0 flex w-full items-center justify-between border-b border-white/10 bg-black/20 px-3 py-2.5 backdrop-blur-sm">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-2.5 w-2.5 rounded-full bg-red-400/90"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-amber-300/90"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/90"></span>
                                    </div>
                                    <span class="truncate text-[10px] font-medium uppercase tracking-wider text-white/70">
                                        <?php echo strtolower(str_replace(' ', '-', $project['title'])); ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="text-xl font-bold text-white sm:text-2xl">
                                    <?php echo $project['title']; ?>
                                </h3>
                                <p class="mt-1 text-sm text-slate-400">
                                    <?php echo $project['subtitle']; ?>
                                </p>
                                <p class="mt-3 text-base leading-relaxed text-slate-300">
                                    <?php echo $project['description']; ?>
                                </p>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    <?php foreach ($project['tags'] as $tag): ?>
                                        <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs text-slate-200">
                                            <?php echo $tag; ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Hover CTA -->
                                <div class="mt-auto pt-5 flex items-center gap-2 text-sm font-medium text-sky-300 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    <?php if ($project['linkType'] === 'github'): ?>
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                        </svg>
                                        <span>View on GitHub</span>
                                    <?php else: ?>
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                        <span>View Live Site</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="section-padding">
            <div class="mx-auto max-w-6xl px-4">
                <div class="mb-10 text-center">
                    <h2 class="text-2xl font-semibold text-slate-50 sm:text-3xl">
                        Let's build something together.
                    </h2>
                    <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-slate-300">
                        Whether you're looking for an intern, a junior developer, or someone to collaborate on a project, I'd love to hear from you.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-8 md:grid-cols-[0.55fr_0.45fr] md:gap-8 lg:grid-cols-[0.6fr_0.4fr] lg:gap-10">
                    <!-- Contact Form -->
                    <form id="contact-form" class="rounded-2xl border border-white/10 bg-white/[0.05] p-6 backdrop-blur-[10px] transition-[border-color] duration-300 md:p-8 lg:p-10">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-[#60a5fa]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white">
                                Send me a message
                            </h3>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="user_name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-[#94a3b8]">
                                    NAME
                                </label>
                                <input type="text" id="user_name" name="user_name" placeholder="Your name" required class="w-full rounded-lg border border-white/20 bg-white/[0.05] px-4 py-3 text-base text-white outline-none transition-[border-color,box-shadow] duration-300 placeholder:text-slate-500 focus:border-[#8b5cf6] focus:shadow-[0_0_0_3px_rgba(139,92,246,0.1)]">
                            </div>

                            <div>
                                <label for="user_email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-[#94a3b8]">
                                    EMAIL
                                </label>
                                <input type="email" id="user_email" name="user_email" placeholder="you@example.com" required class="w-full rounded-lg border border-white/20 bg-white/[0.05] px-4 py-3 text-base text-white outline-none transition-[border-color,box-shadow] duration-300 placeholder:text-slate-500 focus:border-[#8b5cf6] focus:shadow-[0_0_0_3px_rgba(139,92,246,0.1)]">
                            </div>

                            <div>
                                <label for="message" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-[#94a3b8]">
                                    MESSAGE
                                </label>
                                <textarea id="message" name="message" rows="6" placeholder="Tell me about the role, project, or idea..." required class="min-h-[120px] w-full resize-y rounded-lg border border-white/20 bg-white/[0.05] px-4 py-3 text-base text-white outline-none transition-[border-color,box-shadow] duration-300 placeholder:text-slate-500 focus:border-[#8b5cf6] focus:shadow-[0_0_0_3px_rgba(139,92,246,0.1)]"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="mt-6 flex items-center justify-center rounded-lg bg-gradient-to-r from-[#8b5cf6] to-[#3b82f6] px-8 py-3 text-base font-medium text-white shadow-lg transition-[filter,transform] duration-300 hover:brightness-110 active:scale-[0.98]">
                            Send message
                        </button>

                        <div id="form-message" class="mt-4 min-h-[1.5rem] text-sm transition-opacity duration-300"></div>
                    </form>

                    <!-- Contact Info -->
                    <div class="rounded-2xl border border-white/10 bg-white/[0.05] p-6 md:p-8 lg:h-fit lg:p-10">
                        <h3 class="text-lg font-semibold text-white">
                            Prefer email or socials?
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-[#cbd5e1]">
                            You can also reach me directly through email or connect with me on GitHub and LinkedIn.
                        </p>

                        <div class="mt-6 space-y-5">
                            <a href="mailto:theadc24@gmail.com" class="flex items-center gap-3 text-[#cbd5e1] transition-all duration-300 hover:text-white">
                                <svg class="h-5 w-5 text-[#60a5fa]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>theadc24@gmail.com</span>
                            </a>

                            <a href="https://github.com/jaywongay" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-[#cbd5e1] transition-all duration-300 hover:text-white">
                                <svg class="h-5 w-5 text-[#60a5fa]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                                <span>github.com/jaywongay</span>
                            </a>

                            <a href="https://www.linkedin.com/in/althea-dela-cruz-6592a43a8/" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-[#cbd5e1] transition-all duration-300 hover:text-white">
                                <svg class="h-5 w-5 text-[#60a5fa]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                                <span>linkedin.com/in/althea-dela-cruz</span>
                            </a>
                        </div>

                        <p class="mt-6 text-sm leading-relaxed text-[#94a3b8]">
                            I'm currently open to internship and junior front-end roles, as well as design-focused collaborations.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 bg-slate-950/90">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-4 text-xs text-slate-500 sm:flex-row">
            <p>© <?php echo date('Y'); ?> Althea Dela Cruz. All rights reserved.</p>
            <p>
                Designed &amp; built by 
                <span class="font-medium text-slate-300">Althea Dela Cruz</span>.
            </p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('mobile-menu').classList.add('hidden');
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 10) {
                navbar.style.backgroundColor = 'rgba(10, 25, 47, 0.95)';
                navbar.style.backdropFilter = 'blur(12px)';
                navbar.style.borderBottom = '1px solid rgba(30, 41, 59, 0.8)';
            } else {
                navbar.style.backgroundColor = 'rgba(10, 25, 47, 0.8)';
                navbar.style.backdropFilter = 'none';
                navbar.style.borderBottom = 'none';
            }
        });

        // Contact form handling (you can integrate with EmailJS or PHP mail)
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formMessage = document.getElementById('form-message');
            formMessage.textContent = 'Message sent! Thank you for reaching out.';
            formMessage.style.color = '#10b981';
            
            // Reset form
            this.reset();
            
            // Hide message after 5 seconds
            setTimeout(() => {
                formMessage.textContent = '';
            }, 5000);
        });
    </script>
</body>
</html>
