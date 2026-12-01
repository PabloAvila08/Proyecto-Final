<?php

namespace App\Http\Controllers;

use App\Mail\ResumenMensualGastos;
use App\Models\Categoria;
use App\Models\Gasto;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class GastoController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->gastos()->with('categorias')->latest('fecha');

        if ($request->filled('categoria_id')) {
            $query->whereHas('categorias', function ($q) use ($request) {
                $q->where('categorias.id', $request->categoria_id);
            });
        }

        if ($request->filled('mes')) {
            $fecha = Carbon::parse($request->mes . '-01');
            $query->whereYear('fecha', $fecha->year)
                  ->whereMonth('fecha', $fecha->month);
        }

        $gastos = $query->paginate(10)->withQueryString();
        $categorias = Categoria::orderBy('clasificacion')->get();
        $totalFiltrado = (clone $query)->sum('monto');

        return view('gastos.index', compact('gastos', 'categorias', 'totalFiltrado'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('clasificacion')->get();
        return view('gastos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string', 'max:255'],
            'forma_pago' => ['required', 'in:efectivo,credito,debito'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'categorias' => ['required', 'array', 'min:1'],
            'categorias.*' => ['exists:categorias,id'],
            'imagen' => ['nullable', 'image', 'max:10240'], // Máx 10 MB
        ]);

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('comprobantes', 'public');
        }

        $gasto = $request->user()->gastos()->create([
            'fecha' => $validated['fecha'],
            'descripcion' => $validated['descripcion'],
            'forma_pago' => $validated['forma_pago'],
            'monto' => $validated['monto'],
            'imagen' => $rutaImagen,
        ]);

        $gasto->categorias()->sync($validated['categorias']);

        return redirect()->route('gastos.index')
            ->with('status', 'Gasto registrado correctamente.');
    }

    public function show(Gasto $gasto)
    {
        Gate::authorize('view', $gasto);
        $gasto->load('categorias');

        return view('gastos.show', compact('gasto'));
    }

    public function edit(Gasto $gasto)
    {
        Gate::authorize('update', $gasto);
        $categorias = Categoria::orderBy('clasificacion')->get();
        $gasto->load('categorias');

        return view('gastos.edit', compact('gasto', 'categorias'));
    }

    public function update(Request $request, Gasto $gasto)
    {
        Gate::authorize('update', $gasto);

        $validated = $request->validate([
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string', 'max:255'],
            'forma_pago' => ['required', 'in:efectivo,credito,debito'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'categorias' => ['required', 'array', 'min:1'],
            'categorias.*' => ['exists:categorias,id'],
            'imagen' => ['nullable', 'image', 'max:10240'],
        ]);

        if ($request->hasFile('imagen')) {
            if ($gasto->imagen) {
                Storage::disk('public')->delete($gasto->imagen);
            }
            $gasto->imagen = $request->file('imagen')->store('comprobantes', 'public');
        }

        $gasto->update([
            'fecha' => $validated['fecha'],
            'descripcion' => $validated['descripcion'],
            'forma_pago' => $validated['forma_pago'],
            'monto' => $validated['monto'],
            'imagen' => $gasto->imagen,
        ]);

        $gasto->categorias()->sync($validated['categorias']);

        return redirect()->route('gastos.index')
            ->with('status', 'Gasto actualizado correctamente.');
    }

    public function destroy(Gasto $gasto)
    {
        Gate::authorize('delete', $gasto);

        if ($gasto->imagen) {
            Storage::disk('public')->delete($gasto->imagen);
        }

        $gasto->delete();

        return redirect()->route('gastos.index')
            ->with('status', 'Gasto eliminado correctamente.');
    }

    public function enviarReporteMensual(Request $request)
    {
        $request->validate([
            'mes' => ['nullable', 'date_format:Y-m'],
        ]);

        $fecha = $request->filled('mes')
            ? Carbon::parse($request->mes . '-01')
            : now();

        $gastos = $request->user()->gastos()
            ->with('categorias')
            ->whereYear('fecha', $fecha->year)
            ->whereMonth('fecha', $fecha->month)
            ->orderBy('fecha')
            ->get();

        $total = (float) $gastos->sum('monto');
        $mesNombre = $fecha->translatedFormat('F Y');

        Mail::to($request->user()->email)->send(
            new ResumenMensualGastos($request->user(), $gastos, $total, $mesNombre)
        );

        return back()->with('status', "Reporte de {$mesNombre} enviado a {$request->user()->email}.");
    }
}