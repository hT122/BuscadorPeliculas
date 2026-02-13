<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMashup — Explorer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@500;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            background-color: #000000;
            color: #ffffff;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* ESTILO OHNO: Letra gorda, junta y en mayúsculas */
        h1,
        h2,
        h3,
        .navbar-brand,
        button {
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
            letter-spacing: -3px;
            /* Esto hace que las letras se "peguen" como en TikTok */
            line-height: 0.9;
        }

        .apple-card {
            background: #1c1c1e;
            border: 1px solid #2c2c2e;
            transition: all 0.3s ease;
        }

        .apple-card:hover {
            transform: translateY(-5px);
            border-color: #30d158;
        }

        .neon-green {
            color: #30d158;
        }

        .bg-neon-green {
            background-color: #30d158;
        }

        .input-dark {
            background: #1c1c1e;
            border: 1px solid #3a3a3c;
            color: white;
        }
    </style>
</head>

<body class="antialiased">

    <nav class="border-b border-zinc-800 bg-black/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-black tracking-tighter uppercase">
                Cine<span class="neon-green">Mashup</span>
            </a>

            <div class="flex items-center gap-6 text-sm font-medium">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-zinc-400 hover:text-white transition">Mi Lista</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-zinc-500 hover:text-red-400 transition">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-zinc-400 hover:text-white transition">Entrar</a>
                    <a href="{{ route('register') }}"
                        class="bg-white text-black px-4 py-2 rounded-full font-bold hover:bg-neon-green transition">Empezar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="max-w-3xl mx-auto text-center mb-20">
            <h1 class="text-7xl md:text-9xl font-black mb-10 italic">
                Busca. <br>
                Evalúa. <br>
                <span class="neon-green">Guarda.</span>
            </h1>
            <form action="{{ route('movies.search') }}" method="GET" class="relative group">
                <input type="text" name="query"
                    class="w-full input-dark rounded-2xl p-5 pl-7 text-lg outline-none transition-all shadow-2xl"
                    placeholder="Nombre de la película..." value="{{ $search ?? '' }}">
                <button type="submit"
                    class="absolute right-3 top-3 bg-neon-green text-black px-6 py-2 rounded-xl font-bold hover:scale-105 transition active:scale-95">
                    Buscar
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($movies as $movie)
                <div class="apple-card rounded-3xl overflow-hidden flex flex-col shadow-2xl">
                    <div class="relative group">
                        @if (isset($movie['poster_path']))
                            <img src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}"
                                class="w-full h-[450px] object-cover grayscale-[20%] group-hover:grayscale-0 transition duration-500">
                        @else
                            <div
                                class="w-full h-[450px] bg-zinc-900 flex items-center justify-center text-zinc-600 font-bold uppercase tracking-widest text-xs">
                                Sin Poster</div>
                        @endif
                        <div
                            class="absolute bottom-4 left-4 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full border border-zinc-700">
                            <span class="neon-green font-bold text-sm">★
                                {{ number_format($movie['vote_average'] ?? 0, 1) }}</span>
                        </div>
                    </div>

                    <div class="p-6 flex-grow flex flex-col">
                        <h3 class="text-xl font-bold mb-4 tracking-tight leading-tight">{{ $movie['title'] }}</h3>

                        @auth
                            <form action="{{ route('reviews.store') }}" method="POST" class="mt-auto space-y-4">
                                @csrf
                                <input type="hidden" name="tmdb_id" value="{{ $movie['id'] }}">
                                <input type="hidden" name="title" value="{{ $movie['title'] }}">
                                <input type="hidden" name="poster_path" value="{{ $movie['poster_path'] ?? '' }}">

                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] uppercase tracking-widest text-zinc-500 font-bold">Puntuación</label>
                                    <select name="rating" class="w-full input-dark rounded-xl text-xs p-2 outline-none">
                                        <option value="5">★★★★★ Excelente</option>
                                        <option value="4">★★★★ Muy buena</option>
                                        <option value="3" selected>★★★ Normal</option>
                                        <option value="2">★★ Mala</option>
                                        <option value="1">★ Horrible</option>
                                    </select>
                                </div>

                                <textarea name="comment" class="w-full input-dark rounded-xl text-xs p-3 outline-none" rows="2"
                                    placeholder="Tu opinión corta..." required></textarea>

                                <button type="submit"
                                    class="w-full bg-white text-black py-3 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-neon-green transition duration-300">
                                    Añadir a Colección
                                </button>
                            </form>
                        @else
                            <div class="mt-auto pt-6 border-t border-zinc-800 text-center">
                                <a href="{{ route('login') }}"
                                    class="text-zinc-500 hover:text-neon-green text-xs font-bold uppercase tracking-widest transition">Identifícate
                                    para guardar</a>
                            </div>
                        @endauth
                    </div>
                </div>
            @empty
                @if ($search)
                    <div class="col-span-full text-center py-20">
                        <p class="text-zinc-600 text-xl font-light">No hay resultados para esta búsqueda.</p>
                    </div>
                @endif
            @endforelse
        </div>
    </main>

    <footer class="py-20 text-center border-t border-zinc-900">
        <p class="text-zinc-600 text-xs tracking-widest uppercase">© 2026 CineMashup — Designed by Minimalist Studio</p>
    </footer>
</body>

</html>
