<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Clima</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-slate-800 mb-6">Consultar Clima</h1>

        <form action="{{ route('clima') }}" method="GET" class="mb-6 flex gap-2">
            <input type="text" name="ciudad" placeholder="Ej. Tuxpan, CDMX..." value="{{ $ciudad }}"
                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                Buscar
            </button>
        </form>

        @if($clima)
            <div class="text-center">
                <h2 class="text-xl font-semibold text-slate-700">
                    {{ $clima['name'] }}
                </h2>
                <p class="text-sm text-slate-400">{{ $clima['sys']['country'] }}</p>

                <div class="flex items-center justify-center my-4">
                    <img src="https://openweathermap.org/img/wn/{{ $clima['weather'][0]['icon'] }}@2x.png" alt="Icono clima"
                        class="w-20 h-20">
                    <span class="text-5xl font-extrabold text-slate-800">
                        {{ round($clima['main']['temp']) }}°C
                    </span>
                </div>

                <p class="text-lg font-medium text-slate-600 capitalize">
                    {{ $clima['weather'][0]['description'] }}
                </p>

                <div class="grid grid-cols-2 gap-4 mt-6 pt-4 border-t border-slate-100 text-sm text-slate-600">
                    <div>
                        <span class="block font-bold">Humedad</span>
                        <span>{{ $clima['main']['humidity'] }}%</span>
                    </div>
                    <div>
                        <span class="block font-bold">Viento</span>
                        <span>{{ round($clima['wind']['speed'] * 3.6) }} km/h</span>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-red-50 text-red-600 p-4 rounded-lg text-center">
                No se pudieron obtener los datos para "{{ $ciudad }}". Intenta con otra ciudad.
            </div>
        @endif
    </div>

</body>

</html>