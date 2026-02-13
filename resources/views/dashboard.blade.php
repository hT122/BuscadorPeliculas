<x-app-layout>
    <div class="min-h-screen bg-black text-white selection:bg-green-500 selection:text-black font-sans">
        <div class="max-w-7xl mx-auto px-6 py-16">

            <!-- Encabezado -->
            <div class="flex justify-between items-end mb-16">
                <div>
                    <h2 class="text-4xl font-semibold tracking-tighter text-white mb-2">
                        Biblioteca
                    </h2>
                    <p class="text-gray-500 font-medium">Tus películas guardadas.</p>
                </div>
                <a href="{{ route('movies.search') }}" class="inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-black transition-all duration-200 bg-white rounded-full hover:bg-green-500 hover:text-white">
                    <span class="mr-2">+ Nueva Reseña</span>
                </a>
            </div>

            <!-- Grid de Películas -->
            @if($myReviews->isEmpty())
                <div class="flex flex-col items-center justify-center h-96 border border-dashed border-gray-800 rounded-3xl text-center">
                    <div class="w-16 h-16 bg-gray-900 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <h3 class="text-xl font-medium text-white">Está muy vacío aquí</h3>
                    <p class="text-gray-500 mt-2">Empieza a añadir películas a tu colección.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                    @foreach($myReviews as $review)
                        <!-- Tarjeta Minimalista -->
                        <div class="group flex flex-col bg-transparent">
                            <!-- Imagen -->
                            <div class="relative aspect-[16/9] rounded-2xl overflow-hidden mb-6 bg-gray-900">
                                <img src="https://image.tmdb.org/t/p/w500{{ $review->poster_path }}"
                                     alt="{{ $review->title }}"
                                     class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 ease-out">

                                <div class="absolute top-4 right-4 bg-black/80 backdrop-blur-md px-3 py-1 rounded-lg border border-white/10">
                                    <span class="text-green-500 font-bold">{{ $review->rating }}</span><span class="text-gray-500 text-xs">/10</span>
                                </div>
                            </div>

                            <!-- Contenido -->
                            <div class="flex-1 flex flex-col">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-semibold text-white leading-tight group-hover:text-green-500 transition-colors">
                                    {{ $review->title }}
                                    </h3>
                                    <span class="text-xs text-gray-600 font-mono mt-1">{{ $review->created_at->format('d M') }}</span>
                                </div>

                                <p class="text-gray-400 text-sm leading-relaxed line-clamp-3 mb-6">
                                    "{{ $review->comment }}"
                                </p>

                                <!-- Acciones -->
                                <div class="mt-auto pt-4 border-t border-gray-900 flex justify-between items-center">
                                    <form action="{{ route('reviews.destroy', $review) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-gray-600 hover:text-red-500 transition-colors">
                                            Eliminar reseña
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
