<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodexiaHub | Full Stack Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .gradient-text {
            background: linear-gradient(90deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-gray-200 selection:bg-blue-500/30">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-50 glass border-b border-white/5">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#" class="text-xl font-bold tracking-tighter">
                <span class="text-blue-500">&lt;</span>Codexia<span class="text-purple-500">/</span>Hub<span class="text-blue-500">&gt;</span>
            </a>
            <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-400 items-center">
                <a href="#inicio" class="hover:text-white transition-colors">Inicio</a>
                <a href="#proyectos" class="hover:text-white transition-colors">Proyectos</a>
                <a href="#skills" class="hover:text-white transition-colors">Habilidades</a>
                <a href="#contacto" class="hover:text-white transition-colors">Contacto</a>
                
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hover:text-white transition-colors">Dashboard</a>
                        @if(Auth::user()->role === 'admin')
                            <a href="/admin" class="hover:text-white transition-colors">Admin Panel</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-white transition-colors">Salir</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-white transition-colors">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-white transition-all text-xs font-semibold">Registrarse</a>
                        @endif
                    @endauth
                @endif
            </div>
            <button class="md:hidden text-gray-400" onclick="toggleMenu()">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="min-h-screen flex items-center pt-20 px-6">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-blue-500 font-semibold mb-4 tracking-wide uppercase text-sm">Disponible para nuevos retos</h2>
                <h1 class="text-5xl md:text-7xl font-bold leading-tight mb-6">
                    Construyendo el <span class="gradient-text">futuro</span> a través del código.
                </h1>
                <p class="text-gray-400 text-lg mb-8 max-w-lg">
                    Especializado en el desarrollo de aplicaciones escalables, arquitectura de software y resolución de problemas complejos.
                </p>
                <div class="flex space-x-4">
                    <a href="#proyectos" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 rounded-full font-medium transition-all transform hover:scale-105">Ver Proyectos</a>
                    <a href="#contacto" class="px-8 py-3 glass rounded-full font-medium hover:bg-white/5 transition-all">Contacto</a>
                </div>
            </div>
            <div class="relative hidden md:block">
                <div class="w-72 h-72 bg-blue-600/20 rounded-full blur-3xl absolute top-0 right-0"></div>
                <div class="w-72 h-72 bg-purple-600/20 rounded-full blur-3xl absolute bottom-0 left-0"></div>
                <div class="glass p-8 rounded-2xl relative overflow-hidden">
                    <pre class="text-xs text-blue-300">
<code><span class="text-purple-400">const</span> developer = {
  name: <span class="text-green-400">"$Francisco $Gómez"</span>,
  role: <span class="text-green-400">'Full Stack Engineer'</span>,
  passion: <span class="text-green-400">'Clean Code'</span>,
  traits: [
    <span class="text-green-400">'Problem Solver'</span>,
    <span class="text-green-400">'Lifelong Learner'</span>
  ],
  solve: (problem) => {
    <span class="text-purple-400">return</span> <span class="text-yellow-400">"Optimized Solution"</span>;
  }
};</code>
                    </pre>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="proyectos" class="py-24 px-6 bg-[#0c0c0c]">
        <div class="max-w-6xl mx-auto">
            <div class="mb-16">
                <h2 class="text-3xl font-bold mb-4">Proyectos Destacados</h2>
                <div class="w-20 h-1 bg-blue-600"></div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $project)
                <!-- Project Card -->
                <div class="group glass rounded-2xl overflow-hidden hover:border-blue-500/50 transition-all">
                    <div class="h-48 bg-gray-800 flex items-center justify-center overflow-hidden">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->name }}" class="group-hover:scale-110 transition-transform duration-500 opacity-60">
                        @else
                            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80" alt="{{ $project->name }}" class="group-hover:scale-110 transition-transform duration-500 opacity-60">
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex flex-wrap gap-2 mb-4">
                            @php
                                $rawTags = is_string($project->tags) ? explode(',', $project->tags) : ($project->tags ?? []);
                                $tags = array_filter(array_map('trim', $rawTags));
                            @endphp
                            @foreach($tags as $tag)
                                <span class="text-[10px] bg-blue-500/20 text-blue-400 px-2 py-1 rounded">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <h3 class="text-xl font-bold mb-2">{{ $project->name }}</h3>
                        <div class="text-gray-400 text-sm mb-4">{!! $project->description !!}</div>
                        <a href="{{ $project->url ?? '#' }}" target="_blank" class="text-blue-400 text-sm font-semibold inline-flex items-center hover:underline">
                            Saber más
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 col-span-full text-center">No hay proyectos publicados aún.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-24 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4">Stack Tecnológico</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Dominio de diversas herramientas y lenguajes para cubrir todo el ciclo de desarrollo.</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="glass p-6 rounded-xl text-center group hover:bg-blue-600/10 transition-colors">
                    <div class="text-3xl mb-3 group-hover:scale-110 transition-transform">⚛️</div>
                    <h4 class="font-semibold">Frontend</h4>
                    <p class="text-xs text-gray-500 mt-2">React, Next.js, Tailwind</p>
                </div>
                <div class="glass p-6 rounded-xl text-center group hover:bg-green-600/10 transition-colors">
                    <div class="text-3xl mb-3 group-hover:scale-110 transition-transform">🚀</div>
                    <h4 class="font-semibold">Backend</h4>
                    <p class="text-xs text-gray-500 mt-2">Node.js, Python, Go</p>
                </div>
                <div class="glass p-6 rounded-xl text-center group hover:bg-yellow-600/10 transition-colors">
                    <div class="text-3xl mb-3 group-hover:scale-110 transition-transform">💾</div>
                    <h4 class="font-semibold">Databases</h4>
                    <p class="text-xs text-gray-500 mt-2">PostgreSQL, MongoDB, Redis</p>
                </div>
                <div class="glass p-6 rounded-xl text-center group hover:bg-purple-600/10 transition-colors">
                    <div class="text-3xl mb-3 group-hover:scale-110 transition-transform">🛠️</div>
                    <h4 class="font-semibold">DevOps</h4>
                    <p class="text-xs text-gray-500 mt-2">Docker, K8s, GitHub Actions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="py-24 px-6 bg-[#0c0c0c]">
        <div class="max-w-4xl mx-auto glass p-10 rounded-3xl relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-4xl font-bold mb-6 text-center">¿Tienes un proyecto en mente?</h2>
                <p class="text-gray-400 text-center mb-10">Estoy abierto a colaboraciones y nuevas oportunidades laborales. ¡Hablemos!</p>
                
                <form id="contactForm" class="grid grid-cols-1 md:grid-cols-2 gap-6" onsubmit="handleContact(event)">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-400">Nombre</label>
                        <input type="text" required class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors" placeholder="Tu nombre">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-400">Email</label>
                        <input type="email" required class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors" placeholder="tu@email.com">
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-medium text-gray-400">Mensaje</label>
                        <textarea required rows="4" class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors" placeholder="Cuéntame sobre tu proyecto..."></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-lg font-bold transition-all transform active:scale-[0.98]">
                            Enviar Mensaje
                        </button>
                    </div>
                </form>

                <div id="successMessage" class="hidden mt-6 text-center text-green-400 font-medium p-4 glass rounded-lg border-green-500/30">
                    ✅ ¡Mensaje enviado con éxito! Me pondré en contacto contigo pronto.
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 px-6 border-t border-white/5 text-center text-gray-500 text-sm">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center">
            <p>© 2026 CodexiaHub. Hecho con ❤️ y mucho código.</p>
            <div class="flex space-x-6 mt-6 md:mt-0">
                <a href="#" class="hover:text-white transition-colors">GitHub</a>
                <a href="#" class="hover:text-white transition-colors">LinkedIn</a>
                <a href="#" class="hover:text-white transition-colors">Twitter</a>
            </div>
        </div>
    </footer>

    <script>
        function handleContact(event) {
            event.preventDefault();
            const form = document.getElementById('contactForm');
            const success = document.getElementById('successMessage');
            
            // Simulación de envío
            form.style.opacity = '0.5';
            form.style.pointerEvents = 'none';
            
            setTimeout(() => {
                form.classList.add('hidden');
                success.classList.remove('hidden');
            }, 1000);
        }

        function toggleMenu() {
            // Lógica para menú móvil (opcional para implementación completa)
            console.log("Toggle menu");
        }
    </script>
</body>
</html>
