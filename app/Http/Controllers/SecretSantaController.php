<?php

namespace App\Http\Controllers;

use App\Models\SecretSanta2026;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SecretSantaController extends Controller
{
    /**
     * The cutoff date for the secret santa.
     *
     * @var string
     */
    public const CUTOFF_DATE = 'December 11th 2026';

    /**
     * Show the secret santa landing page.
     */
    public function index(): View|RedirectResponse
    {
        $secretSantaRecord = SecretSanta2026::with('match')->where('user_id', Auth::id())->first();

        if ($secretSantaRecord == null) {
            return redirect()->route('secret-santa.opt-in.get');
        }

        return view('secret-santa/index', compact('secretSantaRecord'));
    }

    /**
     * Show the secret-santa opt-in form.
     */
    public function getOptIn(): View|RedirectResponse
    {
        $secretSantaRecord = SecretSanta2026::firstOrNew(['user_id' => Auth::id()]);

        if ($secretSantaRecord->match_id != null || new Carbon(SecretSantaController::CUTOFF_DATE) < Carbon::now()) {
            return redirect()->route('home');
        }

        return view('secret-santa/opt-in', compact('secretSantaRecord'));
    }

    /**
     * Process the secret-santa opt-in form.
     */
    public function postOptIn(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'message' => 'required|string',
        ]);

        SecretSanta2026::updateOrCreate(
            ['user_id' => Auth::id()],
            array_merge(
                $request->input(),
                ['user_id' => Auth::id()],
            )
        );

        return redirect()->route('secret-santa.index');
    }
}
