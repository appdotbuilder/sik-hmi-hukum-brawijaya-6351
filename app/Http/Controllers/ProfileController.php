<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKaderProfileRequest;
use App\Models\Komisariat;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        $user = $request->user();
        $profile = $user->kaderProfile;
        $komisariats = Komisariat::all();

        return Inertia::render('profile/edit', [
            'profile' => $profile,
            'komisariats' => $komisariats,
            'bloodTypes' => ['A', 'B', 'AB', 'O'],
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(StoreKaderProfileRequest $request)
    {
        $user = $request->user();
        $profile = $user->kaderProfile;

        if (!$profile) {
            $defaultKomisariat = Komisariat::first();
            $profile = $user->kaderProfile()->create([
                'nama' => $user->name,
                'komisariat_id' => $defaultKomisariat->id,
                'jurusan' => 'Hukum',
                'pt' => 'Universitas Brawijaya',
            ]);
        }

        $profile->update($request->validated());
        
        // Check if profile is now complete and mark it
        $isComplete = !empty($profile->nama) && 
                     !empty($profile->no_whatsapp) && 
                     !empty($profile->alamat_malang) &&
                     !empty($profile->golongan_darah);
                     
        if ($isComplete) {
            $profile->update(['profile_completed' => true]);
        }

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Store a newly uploaded profile photo.
     */
    public function store(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = $request->user();
        $profile = $user->kaderProfile;

        if (!$profile) {
            return redirect()->back()->withErrors(['photo' => 'Profil tidak ditemukan.']);
        }

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($profile->photo_path) {
                \Storage::disk('public')->delete($profile->photo_path);
            }

            // Store new photo
            $path = $request->file('photo')->store('profile-photos', 'public');
            $profile->update(['photo_path' => $path]);
        }

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}