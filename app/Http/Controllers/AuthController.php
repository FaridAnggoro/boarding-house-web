<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required'],
            ],
            [
                'email.required' => 'email wajib diisi',
                'password.required' => 'password wajib diisi'
            ]
        );

        $infologin =
            [
                'email' => $request->email,
                'password' => $request->password,
            ];

        if (Auth::attempt($infologin)) {
            if (Auth::user()->role_id == 1) {
                return redirect('/admin');
            } elseif (Auth::user()->role_id == 2) {
                return redirect('/owner');
            } elseif (Auth::user()->role_id == 3) {
                return redirect('/finder');
            }
        } else {
            return redirect()->route('login')->withErrors('Email atau password salah!')->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function register()
    {
        $roles = Role::all();
        return view('auth.register', compact('roles'));
    }

    public function create(Request $request)
    {
        // Session::flash('nama', $request->nama);
        // Session::flash('email', $request->email);

        $data = $request->validate(
            [
                'role_id' => ['required'],
                'nama' => ['required'],
                'nomor_telepon' => ['required'],
                'nik' => ['nullable'],
                'upload_ktp' => ['nullable'],
                'email' => ['required', 'email:dns', 'unique:users'],
                'password' => ['required'],
                'password_konfirmasi' => ['required|same:password'],
            ],
            [
                'nama.required' => 'nama wajib diisi',
                'nomor_telepon.required' => 'nomor telepon wajib diisi',
                'email.required' => 'email wajib diisi',
                'password.required' => 'password wajib diisi'
            ]
        );

        $data = [
            'role_id' => $request->role_id,
            'nama' => $request->nama,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ];

        User::create($data);

        return redirect()->route('login')->with('success', 'Registrasi Berhasil');
    }

    public function profile()
    {
        $id = Auth::user()->id;

        $user = User::where('id', $id)->first();

        return view('auth.profile.index', compact('user'));
    }

    public function updateProfile(Request $request, $id)
    {
        $id = Auth::user()->id;

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
            'nomor_telepon' => 'nullable|string',
            'nik' => 'nullable|string',
            'upload_ktp' => ['mimes:png,jpg']
        ]);

        $data['nama'] = $request->nama;
        $data['email'] = $request->email;
        $data['nomor_telepon'] = $request->nomor_telepon;
        $data['nik'] = $request->nik;

        $upload_ktp = $request->file('upload_ktp');

        if ($upload_ktp) {
            $filename = date('Y-m-d') . $upload_ktp->getClientOriginalName();
            $path = 'photo-user/' . $filename;

            Storage::disk('public')->put($path, file_get_contents($upload_ktp));

            $data['upload_ktp'] = $filename;
        }

        User::whereId($id)->update($data);

        return redirect()->back()->with('success', 'Profile berhasil diupdate');
    }
}
