<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Buku;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Project;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $stats = [
            'projects' => Project::count(),
            'galleries' => Galeri::count(),
            'news' => Berita::count(),
            'categories' => Project::whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->count('kategori'),
            'users' => User::count(),
            'students' => Siswa::count(),
            'teachers' => Guru::count(),
            'books' => Buku::count(),
        ];

        $latestProjects = Project::latest()->take(5)->get();
        $latestNews = Berita::latest()->take(5)->get();
        $latestGalleries = Galeri::latest()->take(5)->get();

        $chartData = collect(range(5, 0))
            ->map(function (int $monthsAgo) {
                $date = now()->subMonths($monthsAgo);

                return [
                    'label' => $date->translatedFormat('M'),
                    'projects' => Project::whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count(),
                    'news' => Berita::whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count(),
                    'galleries' => Galeri::whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count(),
                ];
            });

        return view('home', compact(
            'stats',
            'latestProjects',
            'latestNews',
            'latestGalleries',
            'chartData'
        ));
    }
    public function profile()
    {
        return view('admin.profile');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $user->name = $validated['name'];

        if ($request->hasFile('profile_photo')) {
            $oldPhoto = $user->profile_photo;
            $photoPath = $request->file('profile_photo')->store('profile-photos', 'public');

            $user->profile_photo = $photoPath;
            $user->save();

            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        } else {
            $user->save();
        }

        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
