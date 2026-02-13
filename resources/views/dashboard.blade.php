<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMashup — Mi Colección</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <style>
        body { background-color: #FDFDF1; color: #01311F; font-family: 'Space Grotesk', sans-serif; }
        h1, h2, h3, h4, .nav-link {
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
            letter-spacing: -2px;
            color: #01311F;
        }
        .apple-card-dash {
            background: #01311F;
            border-radius: 2.5rem;
            overflow: hidden;
            transition: all 0.4s ease;
        }
        .apple-card-dash:hover { transform: translateY(-10px); }
    </style>
</head>
<body class="antialiased">

    <nav class="border-b border-[#01311F]/10 bg-[#FDFDF1]/90 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-black tracking-tighter">
                CINE<span class="opacity-40">MASHUP</span>
            </a>

            <div class="flex items-center gap-8">
                <span class="text-[10px] font-black uppercase tracking-widest opacity-40">Dashboard</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-[#01311F] text-xs font-black uppercase tracking-widest hover:text-red-700 transition">
                        Salir
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div>
                <h1 class="text-5xl md:text-7xl font-black italic leading-none tracking-[-4px]">
                    Mi <br> <span class="opacity-30">Colección.</span>
                </h1>
            </div>
            <a href="{{ route('movies.search') }}" class="bg-[#01311F] text-[#FDFDF1] px-10 py-4 rounded-2xl font-black text-xs tracking-widest hover:scale-105 transition shadow-lg">
                + BUSCAR MÁS
            </a>
        </div>

        @if($myReviews->isEmpty())
            <div class="text-center py-32 border-2 border-dashed border-[#01311F]/10 rounded-[3rem]">
                <p class="text-[#01311F] opacity-20 text-3xl font-black italic">Tu lista está vacía.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                @foreach($myReviews as $review)
                    <div class="apple-card-dash shadow-2xl flex flex-col">
                        @if($review->poster_path)
                            <img src="https://image.tmdb.org/t/p/w500{{ $review->poster_path }}" class="w-full h-80 object-cover border-b border-[#FDFDF1]/10">
                        @endif

                        <div class="p-10 flex-grow flex flex-col">
                            <h4 class="text-[#FDFDF1] text-2xl font-black mb-4 italic leading-none h-12 overflow-hidden">
                                {{ $review->title }}
                            </h4>

                            <div class="flex gap-1 mb-6">
                                @for($i=0; $i < $review->rating; $i++)
                                    <span class="text-yellow-400 text-xs">★</span>
                                @endfor
                            </div>

                            <p class="text-[#FDFDF1] opacity-60 text-sm italic mb-10 leading-relaxed flex-grow">
                                "{{ $review->comment }}"
                            </p>

                            <div class="flex justify-between items-center pt-6 border-t border-[#FDFDF1]/10">
                                <span class="text-[#FDFDF1] opacity-20 text-[9px] font-black uppercase tracking-[3px]">
                                    {{ $review->created_at->format('d/m/Y') }}
                                </span>

                                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-200 text-[9px] font-black uppercase tracking-[2px] transition" onclick="return confirm('¿Eliminar?')">
                                        ELIMINAR
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="py-20 text-center opacity-20">
        <p class="text-[10px] font-black tracking-[5px] uppercase">CineMashup Collection — 2026</p>
    </footer>

</body>
</html>
