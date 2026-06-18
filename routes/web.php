<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Content\DashboardController;
use App\Http\Controllers\Content\ServiceCallsController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/servicecalls', [ServiceCallsController::class, 'index'])->name('servicecalls.index');
    Route::get('/servicecalls/data', [ServiceCallsController::class, 'data'])->name('servicecalls.data');
    Route::post('/servicecalls/import', [ServiceCallsController::class, 'import'])->name('servicecalls.import');
    Route::get('/servicecalls/template', [ServiceCallsController::class, 'downloadTemplate'])->name('servicecalls.template');

    Route::get('/search-menu', function (Illuminate\Http\Request $request) {
        $searchTerm = $request->query('q', '');

        $menus = [
            ['name' => 'Dashboard', 'url' => url('/dashboard'), 'icon' => 'bi-house-door-fill', 'parent' => 'Artemis Data', 'aliases' => ['home', 'beranda']],
            ['name' => 'Service Call', 'url' => url('/servicecalls'), 'icon' => 'bi-telephone-outbound-fill', 'parent' => 'Artemis Data', 'aliases' => ['service call', 'servicecall']],
            ['name' => 'External Case', 'url' => url('/externalcase'), 'icon' => 'bi-tools', 'parent' => 'Artemis Data', 'aliases' => ['external case']],
            ['name' => 'Inventory', 'url' => url('/inventory'), 'icon' => 'bi-pc-display', 'parent' => 'Artemis Data', 'aliases' => ['inventaris', 'stock']],
            ['name' => 'Theme Generate', 'url' => url('/generate/theme'), 'icon' => 'bi-palette', 'parent' => '', 'aliases' => ['theme', 'tema']],
            ['name' => 'Small Box', 'url' => url('/widgets/small-box'), 'icon' => 'bi-circle', 'parent' => 'Widgets', 'aliases' => []],
            ['name' => 'Info Box', 'url' => url('/widgets/info-box'), 'icon' => 'bi-circle', 'parent' => 'Widgets', 'aliases' => []],
            ['name' => 'Cards', 'url' => url('/widgets/cards'), 'icon' => 'bi-circle', 'parent' => 'Widgets', 'aliases' => ['card', 'kartu']],
        ];

        $results = [];
        if (!empty($searchTerm)) {
            $lower = strtolower($searchTerm);
            foreach ($menus as $menu) {
                $score = 0;
                if (str_contains(strtolower($menu['name']), $lower)) $score += 100;
                if (str_contains(strtolower($menu['parent']), $lower)) $score += 50;
                foreach ($menu['aliases'] as $alias) {
                    if (str_contains(strtolower($alias), $lower)) $score += 80;
                }
                $sim = similar_text($lower, strtolower($menu['name']));
                if ($sim > 2) $score += $sim * 10;
                if ($score > 0) {
                    $menu['similarity'] = min($score, 100);
                    $results[] = $menu;
                }
            }
            usort($results, function ($a, $b) {
                return $b['similarity'] - $a['similarity'];
            });
        }

        return view('content.search-results', compact('searchTerm', 'results'));
    })->name('search.menu');

    Route::get('/api/search-menu-suggestions', function (Illuminate\Http\Request $request) {
        $searchTerm = $request->query('q', '');

        $menus = [
            ['name' => 'Dashboard', 'url' => url('/dashboard'), 'icon' => 'bi-house-door-fill', 'parent' => 'Artemis Data'],
            ['name' => 'Service Call', 'url' => url('/servicecalls'), 'icon' => 'bi-telephone-outbound-fill', 'parent' => 'Artemis Data'],
            ['name' => 'External Case', 'url' => url('/externalcase'), 'icon' => 'bi-tools', 'parent' => 'Artemis Data'],
            ['name' => 'Inventory', 'url' => url('/inventory'), 'icon' => 'bi-pc-display', 'parent' => 'Artemis Data'],
            ['name' => 'Theme Generate', 'url' => url('/generate/theme'), 'icon' => 'bi-palette', 'parent' => ''],
            ['name' => 'Small Box', 'url' => url('/widgets/small-box'), 'icon' => 'bi-circle', 'parent' => 'Widgets'],
            ['name' => 'Info Box', 'url' => url('/widgets/info-box'), 'icon' => 'bi-circle', 'parent' => 'Widgets'],
            ['name' => 'Cards', 'url' => url('/widgets/cards'), 'icon' => 'bi-circle', 'parent' => 'Widgets'],
        ];

        if (empty($searchTerm)) {
            return response()->json([]);
        }

        $lower = strtolower($searchTerm);
        $results = array_values(array_filter($menus, function ($menu) use ($lower) {
            return str_contains(strtolower($menu['name']), $lower) || str_contains(strtolower($menu['parent']), $lower);
        }));

        return response()->json($results);
    });
});
