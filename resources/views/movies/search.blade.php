<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMashup — Explorer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <style>
        /* Paleta Editorial: Crema y Verde Bosque */
        body {
            background-color: #FDFDF1;
            color: #01311F;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* ESTILO OHNO: Letra gorda, junta y en mayúsculas */
        h1, h2, h3, .navbar-brand, button, .nav-link {
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
            letter-spacing: -3px;
            line-height: 0.85;
            color: #01311F;
        }

        .apple-card {
            background: #01311F;
            border: 1px solid #01311F;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .apple-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(1, 49, 31, 0.4);
        }

        .input-editorial {
            background: #ffffff;
            border: 2px solid #01311F;
            color: #01311F;
            transition: all 0.2s;
        }

        .input-editorial:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(1, 49, 31, 0.1);
            border-color: #01311F;
        }
    </style>
</head>
<body class="antialiased">

    <nav class="border-b border-zinc-200 bg-[#FDFDF1]/90 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="/" class="text-2xl font-black tracking-tighter nav-link">
                CINE<span class="opacity-40">MASHUP</span>
            </a>

            <div class="flex items-center gap-8">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link text-xs font-black tracking-widest hover:opacity-60 transition">
                        Mi Lista
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="nav-link text-xs font-black tracking-widest hover:text-red-700 transition cursor-pointer">
                            Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link text-xs font-black tracking-widest hover:opacity-60 transition">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="bg-[#01311F] text-[#FDFDF1] px-6 py-2 rounded-full text-xs font-black tracking-widest hover:scale-105 transition">
                        Empezar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-16 flex flex-col items-center">

        <div class="w-full max-w-4xl mb-20 text-center">
            <h1 class="text-6xl md:text-8xl font-black mb-10 italic tracking-[-5px]">
                Busca. <br>
                Evalúa. <br>
                <span class="opacity-30">Guarda.</span>
            </h1>

            <form action="{{ route('movies.search') }}" method="GET" class="relative max-w-2xl mx-auto">
                <input type="text" name="query"
                       class="w-full input-editorial rounded-2xl p-6 text-xl font-bold shadow-sm"
                       placeholder="Nombre de la película..."
                       value="{{ $search ?? '' }}">
                <button type="submit" class="absolute right-3 top-3 bg-[#01311F] text-[#FDFDF1] px-8 py-3 rounded-xl font-black text-sm hover:scale-105 transition">
                    BUSCAR
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 w-full">
            @forelse($movies as $movie)
                <div class="apple-card rounded-[2.5rem] overflow-hidden flex flex-col shadow-xl">
                    <div class="relative">
                        @if(isset($movie['poster_path']))
                            <img src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}" class="w-full h-[450px] object-cover border-b border-[#01311F]">
                        @else
                            <div class="w-full h-[450px] bg-[#01311F] flex items-center justify-center text-[#FDFDF1]/20 font-black uppercase text-xs tracking-widest">No Image</div>
                        @endif
                        <div class="absolute bottom-4 left-4 bg-[#FDFDF1]/90 backdrop-blur-md px-3 py-1 rounded-full border border-[#01311F]/20">
                            <span class="text-[#01311F] font-black text-xs">★ {{ number_format($movie['vote_average'] ?? 0, 1) }}</span>
                        </div>
                    </div>

                    <div class="p-8 flex-grow flex flex-col text-center">
                        <h3 class="text-[#FDFDF1] text-xl font-black mb-6 italic leading-tight h-14 overflow-hidden">{{ $movie['title'] }}</h3>

                        @auth
                            <form action="{{ route('reviews.store') }}" method="POST" class="mt-auto space-y-4">
                                @csrf
                                <input type="hidden" name="tmdb_id" value="{{ $movie['id'] }}">
                                <input type="hidden" name="title" value="{{ $movie['title'] }}">
                                <input type="hidden" name="poster_path" value="{{ $movie['poster_path'] ?? '' }}">

                                <select name="rating" class="w-full bg-[#FDFDF1]/10 border border-[#FDFDF1]/20 text-[#FDFDF1] rounded-xl text-[10px] font-black uppercase p-3 outline-none">
                                    <option value="5" class="text-black">★★★★★ Increíble</option>
                                    <option value="4" class="text-black">★★★★ Muy buena</option>
                                    <option value="3" selected class="text-black">★★★ Normal</option>
                                    <option value="2" class="text-black">★★ Mala</option>
                                    <option value="1" class="text-black">★ Horrible</option>
                                </select>

                                <textarea name="comment" class="w-full bg-[#FDFDF1]/10 border border-[#FDFDF1]/20 text-[#FDFDF1] rounded-xl text-xs p-4 outline-none placeholder-[#FDFDF1]/40" rows="2" placeholder="TU CRÍTICA..." required></textarea>

                                <button type="submit" class="w-full bg-[#FDFDF1] text-[#01311F] py-4 rounded-2xl font-black text-[10px] tracking-[2px] hover:bg-white transition duration-300">
                                    AÑADIR A MI LISTA
                                </button>
                            </form>
                        @else
                            <div class="mt-auto pt-6 border-t border-[#FDFDF1]/10 text-center">
                                <a href="{{ route('login') }}" class="text-[#FDFDF1]/50 hover:text-[#FDFDF1] text-[10px] font-black tracking-widest transition">LOGIN PARA GUARDAR</a>
                            </div>
                        @endauth
                    </div>
                </div>
            @empty
                @if($search)
                    <div class="col-span-full text-center py-20 opacity-20">
                        <p class="text-4xl font-black italic tracking-tighter">Sin resultados.</p>
                    </div>
                @endif
            @endforelse
        </div>
    </main>

    <footer class="py-20 text-center border-t border-zinc-200">
        <p class="text-[#01311F] opacity-30 text-[10px] font-black tracking-[4px] uppercase">© 2026 CineMashup — Editorial Edition</p>
    </footer>
</body>
</html>
