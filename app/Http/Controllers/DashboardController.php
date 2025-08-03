<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\Absensi;
use App\Models\KaderProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Check if profile is complete for kaders
        $profileComplete = true;
        if ($user->isKader()) {
            $profile = $user->kaderProfile;
            $profileComplete = $profile && $profile->profile_completed;
        }

        // Get statistics based on user role
        $stats = $this->getStatsForUser($user);

        // Get inspirational quote
        $quote = $this->getRandomQuote();

        return Inertia::render('dashboard', [
            'stats' => $stats,
            'profileComplete' => $profileComplete,
            'quote' => $quote,
        ]);
    }

    /**
     * Get statistics based on user role.
     */
    protected function getStatsForUser(User $user): array
    {
        if ($user->isAdministrator()) {
            return [
                'total_users' => User::count(),
                'total_kaders' => User::where('role', 'kader')->count(),
                'unverified_kaders' => KaderProfile::where('verified_by_admin', false)->count(),
                'total_books' => Book::count(),
                'active_loans' => BookLoan::where('status', 'borrowed')->count(),
                'total_absensis' => Absensi::count(),
            ];
        }

        if ($user->isPengurus()) {
            return [
                'total_kaders' => User::where('role', 'kader')->count(),
                'unverified_kaders' => KaderProfile::where('verified_by_admin', false)->count(),
                'total_books' => Book::count(),
                'pending_loans' => BookLoan::whereNull('approved_by')->count(),
                'my_absensis' => Absensi::where('created_by', $user->id)->count(),
            ];
        }

        // Kader stats
        return [
            'my_loans' => BookLoan::where('user_id', $user->id)->count(),
            'active_loans' => BookLoan::where('user_id', $user->id)->where('status', 'borrowed')->count(),
            'total_books' => Book::count(),
            'digital_books' => Book::where('type', 'digital')->count(),
            'my_attendances' => $user->absensiRecords()->count(),
        ];
    }

    /**
     * Get a random inspirational quote.
     */
    protected function getRandomQuote(): array
    {
        $quotes = [
            [
                'text' => 'Dan barangsiapa yang bertakwa kepada Allah niscaya Dia akan mengadakan baginya jalan keluar.',
                'source' => 'QS. At-Talaq: 2',
            ],
            [
                'text' => 'Sesungguhnya sesudah kesulitan itu ada kemudahan.',
                'source' => 'QS. Al-Insyirah: 6',
            ],
            [
                'text' => 'Dan hanya kepada Tuhanmulah hendaknya kamu berharap.',
                'source' => 'QS. Al-Insyirah: 8',
            ],
            [
                'text' => 'Barangsiapa yang menempuh suatu jalan untuk mencari ilmu, maka Allah akan memudahkan baginya jalan menuju surga.',
                'source' => 'HR. Muslim',
            ],
            [
                'text' => 'Tuntutlah ilmu dari buaian hingga liang lahat.',
                'source' => 'HR. Ibnu Abdil Barr',
            ],
            [
                'text' => 'Ilmu itu lebih baik dari harta. Ilmu menjaga engkau dan engkau menjaga harta.',
                'source' => 'Ali bin Abi Thalib',
            ],
        ];

        return $quotes[random_int(0, count($quotes) - 1)];
    }
}