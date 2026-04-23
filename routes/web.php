<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PodcastController;
use App\Services\Service;
use App\Services\FirstService;
use App\Services\ServiceA;
use App\Services\ServiceB;
use App\Services\ServiceC;
// ✅ Podcasts 列表與詳細頁
Route::get('/podcasts', [PodcastController::class, 'index'])->name('podcasts.index');
Route::get('/podcasts/{id}', [PodcastController::class, 'show'])->name('podcasts.show');

// ✅ 零配置 DI 範例：/di
Route::get('/di', function (Service $service) {
    return view('di', [
        'message' => $service->getMessage(),
    ]);
})->name('di');

// ✅ 把首頁 / 也顯示 DI（你要變成 welcome 首頁那頁）
Route::get('/', function (Service $service) {
    return view('di', [
        'message' => $service->getMessage(),
    ]);
})->name('home');

// ✅ 串接範例：/chain
Route::get('/chain', function (FirstService $firstService) {
    return view('chain', [
        'messages' => $firstService->getAllMessages(),
    ]);
})->name('chain');
// ✅ ServiceA/B/C 做成可點按鈕的頁面
Route::get('/service/a', function (ServiceA $serviceA) {
    return view('di', ['message' => $serviceA->getMessage()]);
})->name('service.a');

Route::get('/service/b', function (ServiceB $serviceB) {
    return view('di', ['message' => $serviceB->getMessage()]);
})->name('service.b');

Route::get('/service/c', function (ServiceC $serviceC) {
    return view('di', ['message' => $serviceC->getMessage()]);
})->name('service.c');