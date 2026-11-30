<?php
use App\Http\CatalogController;
use App\Http\ReportController;
use App\Http\TestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

Route::get('/', function () {
    $file = public_path('app/index.html');
    abort_unless(is_file($file),503,'Build the frontend with npm run build.');
    return response()->file($file, ['Cache-Control'=>'no-cache']);
});

Route::prefix('api')->group(function () {
    Route::get('/session', fn (Request $r) => ['user'=>$r->user(),'csrf'=>csrf_token()]);
    Route::post('/login', function (Request $r) {
        $input = $r->validate(['email'=>'required|email|max:254','password'=>'required|string|max:128']);
        if (!Auth::attempt($input)) throw ValidationException::withMessages(['email'=>'E-poçt və ya parol yanlışdır.']);
        $r->session()->regenerate();
        return ['user'=>$r->user(),'csrf'=>csrf_token()];
    })->middleware('throttle:5,1');

    Route::middleware(['auth','throttle:120,1'])->group(function () {
        Route::post('/logout', function (Request $r) {
            Auth::logout();
            $r->session()->invalidate();
            $r->session()->regenerateToken();
            return ['user'=>null,'csrf'=>csrf_token()];
        });
        Route::get('/dashboard',[TestController::class,'dashboard']);
        Route::get('/analysis',[TestController::class,'analysis']);
        Route::get('/{collection}',[CatalogController::class,'index'])->whereIn('collection',['projects','boreholes','samples','equipment']);
        Route::post('/{collection}',[CatalogController::class,'store'])->whereIn('collection',['projects','boreholes','samples','equipment']);
        Route::get('/tests',[TestController::class,'index']);
        Route::post('/tests',[TestController::class,'store']);
        Route::get('/tests/{id}',[TestController::class,'show'])->whereNumber('id');
        Route::put('/tests/{id}',[TestController::class,'update'])->whereNumber('id');
        Route::post('/tests/{id}/revise',[TestController::class,'revise'])->whereNumber('id');
        Route::get('/tests/{id}/audit',[TestController::class,'auditTrail'])->whereNumber('id');
        Route::post('/tests/{id}/{action}',[TestController::class,'transition'])->whereNumber('id')->whereIn('action',['review','approve']);
        Route::post('/calculate',[TestController::class,'preview']);
        Route::get('/reports/{id}/{format}',[ReportController::class,'download'])->whereNumber('id')->whereIn('format',['pdf','excel','csv','json']);
    });
});
