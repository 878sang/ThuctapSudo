<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\ClientLoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\Interfaces\UserServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected UserServiceInterface $userService;

    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Hiển thị Form đăng nhập cho Khách hàng
     */
    public function showLoginForm()
    {
        if (Auth::guard('web')->check()) {
            return redirect('/');
        }
        return redirect('/categories?login=1');
    }

    /**
     * Hiển thị Form đăng nhập cho Admin
     */
    public function showAdminLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            /** @var Admin $admin */
            $admin = Auth::guard('admin')->user();
            if ($admin->role === 'staff') {
                return redirect()->route('admin.products.index');
            }
            return redirect()->route('admin.categories.index');
        }
        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập của Khách hàng
     */
    public function loginClient(ClientLoginRequest $request)
    {
        $credentials = $request->validated();
        $remember = $request->has('remember');

        if ($this->userService->loginClient($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/product');
        }

        return back()->withErrors([
            'login' => 'Bạn đã nhập sai tên đăng nhập hoặc mật khẩu vui lòng kiểm tra lại',
        ])->withInput();
    }

    /**
     * Xử lý đăng nhập của Admin
     */
    public function loginAdmin(AdminLoginRequest $request)
    {
        $credentials = $request->validated();
        $remember = $request->has('remember');

        if ($this->userService->loginAdmin($credentials, $remember)) {
            $request->session()->regenerate();
            /** @var Admin $admin */
            $admin = Auth::guard('admin')->user();
            if ($admin->role === 'staff') {
                return redirect()->route('admin.products.index');
            }
            return redirect()->route('admin.categories.index');
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác hoặc bạn không có quyền quản trị.',
        ])->withInput();
    }

    public function showRegisterForm()
    {
        if (Auth::guard('web')->check()) {
            return redirect('/');
        }
        return view('client.auth.register');
    }

    public function registerSuccess()
    {
        return view('client.auth.register_success');
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = $this->userService->create($data);
        Auth::guard('web')->login($user);

        return redirect()->route('register.success');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('admin.login');
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
