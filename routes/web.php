use App\Http\Controllers\GastoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('gastos.index'))->name('dashboard');
    Route::resource('gastos', GastoController::class);
    Route::post('/gastos/reporte-mensual', [GastoController::class, 'enviarReporteMensual'])
        ->name('gastos.reporte');
});

require __DIR__.'/auth.php';