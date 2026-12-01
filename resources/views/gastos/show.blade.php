<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalle del Gasto
            </h2>
            <a href="{{ route('gastos.index') }}" class="text-sm text-gray-600 hover:underline">
                ← Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 block">Fecha</span>
                        <span class="font-semibold text-gray-900">{{ $gasto->fecha->format('Y-m-d') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Monto</span>
                        <span class="font-semibold text-gray-900">${{ number_format($gasto->monto, 2) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Forma de pago</span>
                        <span class="font-semibold text-gray-900 capitalize">{{ $gasto->forma_pago }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Categorías</span>
                        <div class="flex flex-wrap gap-1 mt-1">
                            @foreach ($gasto->categorias as $cat)
                                <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-800 rounded-full">
                                    {{ $cat->clasificacion }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div>
                    <span class="text-gray-500 text-sm block">Descripción</span>
                    <p class="text-gray-900 mt-1">{{ $gasto->descripcion }}</p>
                </div>

                @if ($gasto->imagen)
                    <div>
                        <span class="text-gray-500 text-sm block mb-2">Comprobante</span>
                        <img src="{{ asset('storage/' . $gasto->imagen) }}" alt="Comprobante del gasto" class="max-h-96 rounded border">
                    </div>
                @endif

                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                    <a href="{{ route('gastos.edit', $gasto) }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-500">
                        Editar
                    </a>
                    <form action="{{ route('gastos.destroy', $gasto) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar este gasto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-500">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>