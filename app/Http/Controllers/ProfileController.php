<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Store new profile-related data (e.g., handling form submissions for non-file data).
     * * Catatan: Untuk upload file, disarankan menggunakan Controller terpisah (UploadController)
     * atau menempatkannya di dalam fungsi 'update' jika itu adalah bagian dari pembaruan profil.
     * * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Contoh validasi data sederhana untuk fungsi 'store'
        $request->validate([
            'bio' => ['nullable', 'string', 'max:500'],
            // Tambahkan aturan validasi lain yang diperlukan
        ]);

        // Simpan data ke model User (contoh: menyimpan 'bio' baru)
        $request->user()->fill([
            'bio' => $request->input('bio'),
            // Tambahkan field lain yang disimpan
        ]);

        $request->user()->save();

        // Mengarahkan kembali ke halaman edit dengan pesan sukses
        return Redirect::route('profile.edit')->with('status', 'Data profil baru berhasil disimpan!');
    }


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}