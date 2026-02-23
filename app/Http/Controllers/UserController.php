<?php

namespace App\Http\Controllers;

use App\Models\User;

use App\Exports\UsersExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(){
        $data = array(
            'title'  => 'Data User',
            'menuAdminUser' => 'active',
            'user'   => User::orderBy('jabatan', 'asc')->get(),
        );
        return view('admin/user/index', $data);
    }

    public function create(){
        $data = array(
            'title'  => 'Tambah Data User',
            'menuAdminUser' => 'active',
        );
        return view('admin/user/create', $data);
    }

    public function store(Request $request){
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|unique:users,email',
            'jabatan'  => 'required',
            'password' => 'required|confirmed|min:8',
        ],[
            'nama.required'     => 'Nama tidak boleh kosong',
            'email.required'    => 'Email tidak boleh kosong',
            'email.unique'      => 'Email sudah terdaftar',
            'jabatan.required'  => 'Jabatan tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
            'password.confirmed'=> 'Konfirmasi password tidak sesuai',
            'password.min'      => 'Password minimal 8 karakter',
        ]);

        $user = new User();
        $user->nama     = $request->nama;
        $user->email    = $request->email;
        $user->jabatan  = $request->jabatan;
        $user->password = Hash::make($request->password);
        $user->is_tugas = false;
        $user->save();

        return redirect()->route('user')->with('success', 'Data user berhasil ditambahkan');


    }

    public function edit($id){
        $data = array(
            'title'  => 'Edit Data User',
            'menuAdminUser' => 'active',
            'user'   => User::findOrFail($id),
        );
        return view('admin/user/edit', $data);
    }

    public function update(Request $request, $id){
        $request->validate([
            'nama'     => 'required',
            'email' => 'required|unique:users,email,'.$id,
            'jabatan'  => 'required',
            'password' => 'nullable|confirmed|min:8',
        ],[
            'nama.required'     => 'Nama tidak boleh kosong',
            'email.required'    => 'Email tidak boleh kosong',
            'email.unique'      => 'Email sudah terdaftar',
            'jabatan.required'  => 'Jabatan tidak boleh kosong',
            'password.confirmed'=> 'Konfirmasi password tidak sesuai',
            'password.min'      => 'Password minimal 8 karakter',
        ]);

        $user = User::with('tugas')->findOrFail($id);
        $user->nama     = $request->nama;
        $user->email    = $request->email;
        $user->jabatan  = $request->jabatan;
        if ($request->jabatan == 'Admin') {
            $user->is_tugas = false;
            $user->tugas()->delete(); // Set is_tugas to false if the user is an Admin
        } 

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('user')->with('success', 'Data user berhasil diubah');
    }

    public function destroy($id){
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user')->with('success', 'Data user berhasil dihapus');
    }

    public function excel(){
        $filename = now()->format('d-m-Y_H.i.s');
        return Excel::download(new UsersExport , 'Data User_'.$filename.'.xlsx');
    }

    public function pdf(){
        $filename = now()->format('d-m-Y_H.i.s');
        $data = array(
            'user' => User::get(),
            'tanggal' => now()->format('d-m-Y'),
            'jam' => now()->format('H:i:s'),
        );

        $pdf = Pdf::loadView('admin.user.pdf', $data);

        return $pdf->setPaper('A4', 'landscape')->download('Data User_'.$filename.'.pdf') ;
    }
}
