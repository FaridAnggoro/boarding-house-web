<?php

namespace App\Http\Controllers;

use App\Models\Info;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function admin()
    {
        $users = User::get();
        return view('admin.index', [
            'admin' => User::where('role_id', 1)->count(),
            'pemilik' => User::where('role_id', 2)->count(),
            'pencari' => User::where('role_id', 3)->count(),
        ], compact('users'));
    }

    public function infoindex()
    {
        $informations = Info::get();
        return view('admin.info.index', compact('informations'));
    }

    public function infoshow($id)
    {
        $information = Info::get();
        return view('admin.info.show', compact('information'));
    }

    public function infocreate()
    {
        return view('admin.info.create');
    }

    public function infostore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'keterangan' => 'required|string'
        ]);

        $item = $request->all();

        // upload gambar
        $item['gambar'] = $request->file('gambar')->store(
            'assets/gallery',
            'public'
        );

        Info::create($item);

        // session flash message
        if ($item) {
            Session::flash('status', 'success');
            Session::flash('message', 'Data Informasi berhasil ditambahkan!');
        }

        return redirect('/info-data');
    }

    public function infoedit(Request $request, $id)
    {
        $information = Info::findOrFail($id);
        return view('admin.info.edit', compact('information'));
    }

    public function infoupdate(Request $request, $id)
    {
        $data = $request->all();

        // upload gambar
        $data['gambar'] = $request->file('gambar')->store(
            'assets/gallery',
            'public'
        );

        $item = Info::findOrFail($id);
        $item->update($data);

        return redirect('/info-data');
    }

    public function infodestroy($id)
    {
        $deletedInformation = Info::findOrFail($id);
        $deletedInformation->delete();

        return redirect('/info-data');
    }

    public function newsindex()
    {
        $newspapers = News::get();
        return view('admin.news.index', compact('newspapers'));
    }

    public function newsshow($id)
    {
        $newspaper = News::get();
        return view('admin.news.show', compact('newspaper'));
    }

    public function newscreate()
    {
        return view('admin.news.create');
    }

    public function newsstore(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|string',
            'judul' => 'required|string',
            'deskripsi' => 'required|string'
        ]);

        $item = $request->all();

        $item['slug'] = Str::slug($request->judul, '-');

        // upload gambar
        $item['gambar'] = $request->file('gambar')->store(
            'assets/gallery',
            'public'
        );

        News::create($item);

        // session flash message
        if ($item) {
            Session::flash('status', 'success');
            Session::flash('message', 'Data artikel berhasil ditambahkan!');
        }

        return redirect('/news-data');
    }

    public function newsedit(Request $request, $id)
    {
        $newspaper = News::findOrFail($id);
        return view('admin.news.edit', compact('newspaper'));
    }

    public function newsupdate(Request $request, $id)
    {
        $data = $request->all();

        // upload gambar
        $data['gambar'] = $request->file('gambar')->store(
            'assets/gallery',
            'public'
        );

        $item = News::findOrFail($id);
        $item->update($data);

        return redirect('/news-data');
    }

    public function newsdestroy($id)
    {
        $deletedNewspaper = News::findOrFail($id);
        $deletedNewspaper->delete();

        return redirect('/news-data')->with('success', 'Data artikel berhasil dihapus!');
    }

    public function profileadminindex()
    {
        return view('admin.profile.index');
    }

    public function userdata()
    {
        $user = User::all();
        return view('admin.biodata.user', compact('user'));
    }
}
