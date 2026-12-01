<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Gasto
            </h2>
            <a href="{{ route('gastos.index') }}" class="text-sm text-gray-600 hover:underline">
                ← Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $seleccionadas = old('categorias', $gasto->categorias->pluck('id')->all());
                @endphp

                <form action="{{ route('gastos.update', $gasto) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="fecha" class="block text-sm font-medium text-gray-700">Fecha</label>
                            <input type="date" name="fecha" id="fecha" value="{{ old('fecha', $gasto->fecha->format('Y-m-d')) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label for="monto" class="block text-sm font-medium text-gray-700">Monto</label>
                            <input type="number" step="0.01" min="0.01" name="monto" id="monto" value="{{ old('monto', $gasto->monto) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                        <input type="text" name="descripcion" id="descripcion" value="{{ old('descripcion', $gasto->descripcion) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label for="forma_pago" class="block text-sm font-medium text-gray-700">Forma de pago</label>
                        <select name="forma_pago" id="forma_pago" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="efectivo" @selected(old('forma_pago', $gasto->forma_pago) === 'efectivo')>Efectivo</option>
                            <option value="credito" @selected(old('forma_pago', $gasto->forma_pago) === 'credito')>Crédito</option>
                            <option value="debito" @selected(old('forma_pago', $gasto->forma_pago) === 'debito')>Débito</option>
                        </select>
                    </div>

                    <div>
                        <span class="block text-sm font-medium text-gray-700 mb-2">Categorías</span>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            @foreach ($categorias as $categoria)
                                <label class="inline-flex items-center space-x-2 text-sm text-gray-700">
                                    <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                                           @checked(in_array($categoria->id, $seleccionadas))
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <span>{{ $categoria->clasificacion }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="imagen" class="block text-sm font-medium text-gray-700">Reemplazar comprobante (opcional, máx. 10 MB)</label>
                        <input type="file" name="imagen" id="imagen" accept="image/*"
                               class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md p-1.5">

                        @if ($gasto->imagen)
                            <div class="mt-3">
                                <p class="text-xs text-gray-500 mb-1">Comprobante actual:</p>
                                <img src="{{ asset('storage/' . $gasto->imagen) }}" alt="Comprobante" class="h-36 rounded border">
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('gastos.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm">
                            Cancelar
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-500">
                            Actualizar gasto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>