<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use App\SpecialDoctor;

class CheckSpecialDoctor extends Middleware
{
    public function handle($request, Closure $next)
    {
        if($request->method() == "POST")
        {
            $special_doctor = SpecialDoctor::where("mobile", $request->mobile)->get();
            if(count($special_doctor))
                return redirect('https://survey.cecs.org.in/validateLogin/'.urlencode(base64_encode($request->mobile."|".$request->password)));
        }

        return $next($request);
    }
}
