<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Mis Gastos
            </h2>
            <a href="{{ route('gastos.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Nuevo gasto
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filtros y envío de reporte mensual --}}
            <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                <form method="GET" action="{{ route('gastos.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label for="categoria_id" class="block text-sm font-medium text-gray-700">Categoría</label>
                        <select name="categoria_id" id="categoria_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Todas</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" @selected(request('categoria_id') == $categoria->id)>
                                    {{ $categoria->clasificacion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="mes" class="block text-sm font-medium text-gray-700">Mes</label>
                        <input type="month" name="mes" id="mes" value="{{ request('mes') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-500">
                            Filtrar
                        </button>
                        <a href="{{ route('gastos.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300">
                            Limpiar
                        </a>
                    </div>

                    <div class="text-right">
                        <span class="text-sm text-gray-500 block">Total filtrado</span>
                        <span class="text-xl font-bold text-gray-900">${{ number_format($totalFiltrado, 2) }}</span>
                    </div>
                </form>

                <form method="POST" action="{{ route('gastos.reporte') }}" class="pt-4 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
                    @csrf
                    <input type="hidden" name="mes" value="{{ request('mes', now()->format('Y-m')) }}">
                    <p class="text-sm text-gray-600">
                        Enviar resumen del mes (<strong>{{ request('mes', now()->format('Y-m')) }}</strong>) a <strong>{{ auth()->user()->email }}</strong>.
                    </p>
                    <button type="submit"
                            class="px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md hover:bg-emerald-500">
                        Enviar reporte por correo
                    </button>
                </form>
            </div>

            {{-- Tabla de gastos --}}
            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="p-6 overflow-x-auto">
                    @if ($gastos->isEmpty())
                        <p class="text-gray-500 text-center py-6">No hay gastos registrados con los filtros actuales.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <th class="py-3 px-4">Fecha</th>
                                    <th class="py-3 px-4">Descripción</th>
                                    <th class="py-3 px-4">Categorías</th>
                                    <th class="py-3 px-4">Forma de pago</th>
                                    <th class="py-3 px-4 text-right">Monto</th>
                                    <th class="py-3 px-4 text-center">Comprobante</th>
                                    <th class="py-3 px-4 text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @foreach ($gastos as $gasto)
                                    <tr>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $gasto->fecha->format('Y-m-d') }}</td>
                                        <td class="py-3 px-4 font-medium text-gray-900">{{ $gasto->descripcion }}</td>
                                        <td class="py-3 px-4">
                                            <div class="flex flex-wrap gap-1">
                                                @foreach ($gasto->categorias as $cat)
                                                    <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-800 rounded-full">
                                                        {{ $cat->clasificacion }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 capitalize">{{ $gasto->forma_pago }}</td>
                                        <td class="py-3 px-4 text-right font-semibold">${{ number_format($gasto->monto, 2) }}</td>
                                        <td class="py-3 px-4 text-center">
                                            @if ($gasto->imagen)
                                                <a href="{{ asset('storage/' . $gasto->imagen) }}" target="_blank"
                                                   class="text-indigo-600 hover:underline text-xs">Ver imagen</a>
                                            @else
                                                <span class="text-gray-400 text-xs">Sin imagen</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-2">
                                            <a href="{{ route('gastos.show', $gasto) }}" class="text-gray-700 hover:underline">Detalle</a>
                                            <a href="{{ route('gastos.edit', $gasto) }}" class="text-indigo-600 hover:underline">Editar</a>
                                            <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('¿Eliminar este gasto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $gastos->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>