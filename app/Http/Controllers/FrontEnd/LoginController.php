<?php

namespace App\Http\Controllers\FrontEnd;

use App\Consts;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Socialite;
use App\Models\User;
use Exception;
use Laravel\Socialite\Facades\Socialite as FacadesSocialite;

class LoginController extends Controller
{

    public function index()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('frontend.home');
        }
        // return redirect()->route('frontend.home');
        return $this->responseView('frontend.pages.user.login');
    }

    public function login(Request $request)
    {
        $url = $request->input('url') ?? route('frontend.home');

        if (Auth::guard('web')->check()) {
            return redirect()->route('frontend.home');
        }

        $email = $request->email;
        $password = $request->password;
        // $attempt = Auth::guard('web')->attempt([
        //     'email' => $email,
        //     'password' => $password,
        //     'status' => Consts::USER_STATUS['active']
        // ]);

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $credentials = [
                'email' => $email,
                'password' => $password,
                'status' => Consts::USER_STATUS['active']
            ];
        } else {
            $credentials = [
                'username' => $email,
                'password' => $password,
                'status' => Consts::USER_STATUS['active']
            ];
        }

        if (Auth::guard('web')->attempt($credentials)) {
            return redirect($url);
        } else {
            return redirect()->back()->with(
                'errorMessage',
                'Tài khoản hoặc mật khẩu không chính xác!'
            );
        }

    }

    public function logout()
    {
        Auth::guard('web')->logout();

        return redirect()->back();
    }

    public function register()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('frontend.home');
        }

        return $this->responseView('frontend.pages.user.register');
    }

    public function redirectToGoogle() {
        return FacadesSocialite::driver('google')->redirect();
    }

    public function handleGoogleCallback() {
        $url = URL::previous() ?? route('frontend.home');
        try {
            $user = FacadesSocialite::driver('google')->user();
            $finduser = User::where('google_id', $user->getId())
                ->orWhere('username', $user->getEmail())
                ->first();

            if ($finduser) {
                $finduser->update([
                    $finduser['google_id'] = $user->getId(),
                    $finduser['status'] = 'active',
                    $finduser['login_at'] = date('Y-m-d H:i:s'),
                ]);

                Auth::login($finduser);
                return redirect()->route('frontend.home');
            } else {
                $newUser = User::updateOrCreate([
                    'name' => $user->getName(), 
					'username' => $user->getEmail(), 
                    'email' => $user->getEmail(), 
                    'google_id' => $user->getId(),
                    'password' => '12345678',
                    'avatar' => $user->getAvatar(),
                    'status' => 'active',
                    'login_at' => date('Y-m-d H:i:s'),
                ]);

                Auth::login($newUser);
                return redirect()->route('frontend.home');
            }
        }
        catch(Exception $e) {
            echo $e->getMessage();
            // return redirect('auth/google');
        }
    }

    public function redirectToFacebook() {
        return Socialite::driver('google')->redirect();
    }
    public function handleFacebookCallback() {
        try {
            $user = Socialite::driver('facebook')->user();
            $finduser = User::where('username', $user->id)->first();
            if ($finduser) {
                Auth::login($finduser);
                return redirect('/');
            } else {
                $newUser = User::create(['name' => $user->name, 'email' => $user->email, 'username' => $user->id]);
                Auth::login($newUser);
                return redirect()->back();
            }
        }
        catch(Exception $e) {
            return redirect('auth/facebook');
        }
    }

}
