<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use App\Models\Chat;
use App\Models\ExportRequest;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\Message;
use App\Models\Letter;
use App\Models\Source;
use App\Models\User;
use App\Models\Inspection;
use App\Models\Jalalian;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

// use Auth;
// use View;

class Badges
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        // $user = Auth::user();
        $user = User::find(Auth::user()->id);
        $start = Carbon::now()->startOfDay();
        $end = Carbon::now()->endOfDay();

        $role = $user->role()->first();
        $letter_not = $source_not = $inspect_not = $ezhar_not = 0;
        if ($user->hasRole('admin|hamyar_admin')) {
            $count_of_pms = Message::where('seen', 0)->where('user_id', '<>', $user->id)->count();
            $source_not = Source::whereNull('seener_id')->count();
            $ezhar_not = ExportRequest::whereNull('seener_id')->count();
            $letter_not = Letter::whereNull('seener_id')->where('id', '>', 2)->count();
            $inspect_not = Inspection::whereNull('seener_id')->count();

            $daryafti = ExportRequest::whereIn('status', [0,1])->where('created_at', '>=', $start)
                ->where('created_at', '<=', $end)->count();
            $ersali = 0;
            View::share('daryafti', $daryafti);
            View::share('ersali', $ersali);
        } elseif ($user->hasRole('moshtari')) {

            $count_of_pms = 0;
        } else {
            $chats = Chat::where('user_id', $user->id)->pluck('id');
            $count_of_pms = Message::where('seen', 0)->whereIn('chat_id', $chats)->where('user_id', '<>', $user->id)->count();
        }
        if ($user->hasRole('admin|hamyar_admin|clearance')) {
            $countOfNotVerified = ExportRequest::whereIn('status', [0, 5])->count();
        } elseif ($user->hasRole('moshtari')) {
            $countOfNotVerified = 0;
        } else {
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $countOfNotVerified = ExportRequest::whereIn('status', [0, 5])->where('factory_id', $factory->factory_id)->count();
        }
        if ($user->hasRole('moshtari')) {
            $countOfVerified = 0;
        } elseif ($role->id != 5 && $role->id != 6 && $role->id != 9) {
            $factory = FactoryUser::where('user_id', Auth::user()->id)->first();
            $countOfVerified = ExportRequest::whereIn('status', [1, 3])->where('factory_id', $factory->factory_id)->count();

            $factory_user = FactoryUser::where('user_id', Auth::user()->id)->first();
            $factory = Factory::find($factory_user->factory_id);
            $ersali = ExportRequest::whereIn('status', [0])->where('created_at', '>=', $start)
                ->where('created_at', '<=', $end)->where('factory_id', $factory->id)
                ->count();

            $daryafti = 0;
            View::share('daryafti', $daryafti);
            View::share('ersali', $ersali);
        } elseif ($role->id == 5 || $role->id == 9) {
            $countOfVerified = ExportRequest::where('status', 1)->orderBy('updated_at', 'DESC')->count();
        } else {
            $countOfVerified = ExportRequest::where('status', 1)->where('tarkhiskar_id', $user->id)->count();
        }
        if ($user->hasRole('financial|manager|export|commerce|tolidi')) {
            $factory = FactoryUser::where('user_id', $user->id)->first();
            View::share('myFactoryId', $factory->factory_id);
        }
        if (Auth::user()->hasRole('manager|export|financial|commerce')) {
            $factoryuser = FactoryUser::where('user_id', Auth::user()->id)->first();
            $factoryuser_factory_id = $factoryuser->factory_id;
            $memberCount = User::where('id', '!=', Auth::user()->id)->whereHas('FactoryUser', function ($factory_user) use ($factoryuser_factory_id) {
                $factory_user->where('factory_id', $factoryuser_factory_id);
            })->count();
            View::share('countOfMembers', $memberCount);
            View::share('factoryWallet', Factory::where('id', $factoryuser->factory_id)->first()->wallet);
            View::share('factoryname', Factory::where('id', $factoryuser->factory_id)->first()->name);
        }
        View::share('countOfNotVerified', $countOfNotVerified);
        View::share('countOfVerified', $countOfVerified);
        View::share('countOfNewMessages', $count_of_pms);

        View::share('ezharNot', $ezhar_not);
        View::share('sourceNot', $source_not);
        View::share('inspectNot', $inspect_not);
        View::share('letterNot', $letter_not);
        return $next($request);
    }
}
