<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Models\AccountRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class AccountRequestController extends Controller
{
    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $exists = User::where('email', $data['email'])->exists()
            || AccountRequest::where('email', $data['email'])->where('status', 'pending')->exists();

        if (! $exists) {
            AccountRequest::create($data);
        }

        // Même réponse dans tous les cas : on ne révèle pas quels e-mails ont un compte.
        return redirect()->route('account-requests.create')
            ->with('status', 'Votre demande a été reçue. Le centre la traitera prochainement.');
    }
}
