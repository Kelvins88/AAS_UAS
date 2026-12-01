<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,Log};
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware {
    public function handle(Request $request, Closure $next, string ...$roles): Response {
        $u = $request->user();
        if (!$u || !$u->is_active || !in_array($u->role, $roles, true)) {
            Log::warning('AKSES_DITOLAK', ['user'=>$u?->id, 'url'=>$request->fullUrl(), 'ip'=>$request->ip()]);
            abort(403);
        }
        $s = $request->session();
        $s->put('login_at', $s->get('login_at', now()->timestamp));
        if (now()->timestamp - $s->get('login_at') > 8 * 3600) {
            Auth::logout();
            $s->invalidate();
            return redirect()->route('login');
        }
        return $next($request);
    }
}