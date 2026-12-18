<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {
        // الثقة بنفق VS Code المحلي فقط، حتى تولّد الروابط والصور https عند مشاركة الرابط المؤقت
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
        // اسم مختصر لوسيط المدير، وتحويل غير المسجلين لرابط الإدارة الخاص
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureAdmin::class]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions) { /* معالجة الأخطاء الافتراضية */ })->create();
