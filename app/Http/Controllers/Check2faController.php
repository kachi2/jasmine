<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Check2faController extends Controller
{
    public function __construct(
        private TwoFactorService $twoFactor,
    ) {}

    public function index(Request $request): View
    {
        $this->twoFactor->sendCode($request->user());

        return view('auth.2fa');
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        if ($this->twoFactor->verify($request->user(), $request->code)) {
            return redirect()->route('admin.index');
        }

        $this->flash(AlertType::Error, 'The code you entered is invalid or Expired');

        return back();
    }
}
