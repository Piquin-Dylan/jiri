<?php

namespace App\Http\Middleware;

use App\Models\Contact;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEvaluatorTokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->route('token') === 'cuB6cFYmumOzXqtCfABDSR9csU9uek9C') {
            return redirect('/jiri');
        }
        return $next($request);
    }
}
