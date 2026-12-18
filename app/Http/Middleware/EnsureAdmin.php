<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Symfony\Component\HttpFoundation\Response;
// وسيط التأكد أن المستخدم المسجل مدير قبل دخول لوحة الإدارة
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // غير المسجل يُحوَّل لصفحة دخول الإدارة، وغير المدير يُمنع
        if (! $request->user()) return redirect()->route('admin.login');
        abort_unless($request->user()->is_admin, 403, 'هذه المنطقة للمدير فقط.');
        return $next($request);
    }
}
