namespace App\Http\Middleware;

use Closure;

class IncreaseTimeouts
{
    public function handle($request, Closure $next)
    {
        set_time_limit(300);
        ini_set('default_socket_timeout', 300);
        
        return $next($request);
    }
}