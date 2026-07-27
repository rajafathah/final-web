<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Country;
use App\Models\Port;
use App\Models\User;
use App\Models\VisitorLog;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Tampilan utama dashboard admin (menampilkan statistik & daftar data CRUD).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_ports' => Port::count(),
            'total_articles' => Article::count(),
            'total_visits' => VisitorLog::count(),
        ];

        $countries = Country::all(['id', 'name', 'iso_code']);
        $ports = Port::with('country')->latest()->paginate(10, ['*'], 'ports_page');
        $articles = Article::with('user')->latest()->paginate(10, ['*'], 'articles_page');
        $users = User::all(['id', 'name', 'email']); // Untuk pilihan penulis artikel
        $visitorLogs = VisitorLog::with('user')->latest()->paginate(15, ['*'], 'visitors_page');

        return view('admin.dashboard', compact('stats', 'countries', 'ports', 'articles', 'users', 'visitorLogs'));
    }

    /**
     * CRUD Pelabuhan: Menyimpan data baru.
     */
    public function storePort(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'country_id' => 'required|exists:countries,id',
            'world_port_index_id' => 'required|string|max:50',
        ]);

        Port::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Port created successfully.');
    }

    /**
     * CRUD Pelabuhan: Mengubah data.
     */
    public function updatePort(Request $request, $id)
    {
        $port = Port::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'country_id' => 'required|exists:countries,id',
            'world_port_index_id' => 'required|string|max:50',
        ]);

        $port->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Port updated successfully.');
    }

    /**
     * CRUD Pelabuhan: Menghapus data.
     */
    public function deletePort($id)
    {
        $port = Port::findOrFail($id);
        $port->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Port deleted successfully.');
    }

    /**
     * CRUD Artikel: Menyimpan data baru.
     */
    public function storeArticle(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:draft,published',
        ]);

        Article::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Article created successfully.');
    }

    /**
     * CRUD Artikel: Mengubah data.
     */
    public function updateArticle(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:draft,published',
        ]);

        $article->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Article updated successfully.');
    }

    /**
     * CRUD Artikel: Menghapus data.
     */
    public function deleteArticle($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Article deleted successfully.');
    }

    /**
     * Menghapus semua log pengunjung.
     */
    public function clearVisitorLogs()
    {
        VisitorLog::truncate();
        return redirect()->route('admin.dashboard')->with('success', 'Visitor logs cleared successfully.');
    }
}
