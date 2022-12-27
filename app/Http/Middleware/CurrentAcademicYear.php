<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;

class CurrentAcademicYear
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('academic_year')) {
            $request->session()->put(
                'academic_year',
                $this->currentAcademicYear()
            );
        }
        return $next($request);
    }

    protected function currentAcademicYear()
    {
        $month = Carbon::now()->format('m');
        $year = Carbon::now()->format('Y');
        if ($month >= 10) {
            $academic_year = $year . '_' . $year + 1;
        } else {
            $academic_year = $year - 1 . '_' . $year;
        }
        return $academic_year;
    }
}