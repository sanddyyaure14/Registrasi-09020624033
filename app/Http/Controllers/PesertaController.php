<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;
use App\Models\Provinsi;
use App\Models\Kabko;

class PesertaController extends Controller
{
    public function index()
    {
        $peserta = Peserta::with(['provinsi', 'kabko'])->get();
        $provinsi = Provinsi::orderBy('nama')->get();

        return view('form', compact('peserta', 'provinsi'));
    }

    public function store(Request $request)
    {
        $foto = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $foto = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $foto);
        }

        Peserta::create([
            'nama' => $request->nama,
            'tempatlahir' => $request->tempat,
            'tanggallahir' => $request->tanggal,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'telepon' => $request->telp,
            'jk' => $request->jeniskelamin,
            'hobi' => $request->hobi,
            'id_provinsi' => $request->provinsi,
            'kabko_id' => $request->kabko ?: null,
            'foto' => $foto
        ]);

        return redirect('/');
    }

    public function edit($id)
{
    $data = Peserta::find($id);
    $peserta = Peserta::with(['provinsi', 'kabko'])->get();
    $provinsi = Provinsi::orderBy('nama')->get();

    return view('form', compact('data', 'peserta', 'provinsi'));
}

    public function update(Request $request, $id)
    {
        $peserta = Peserta::find($id);

        
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $foto = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $foto);

            // hapus foto lama
            if ($peserta->foto && file_exists(public_path('uploads/'.$peserta->foto))) {
                unlink(public_path('uploads/'.$peserta->foto));
            }

            $peserta->foto = $foto;
        }

        $peserta->nama = $request->nama;
        $peserta->tempatlahir = $request->tempat;
        $peserta->tanggallahir = $request->tanggal;
        $peserta->agama = $request->agama;
        $peserta->alamat = $request->alamat;
        $peserta->telepon = $request->telp;
        $peserta->jk = $request->jeniskelamin;
        $peserta->hobi = $request->hobi;
        $peserta->id_provinsi = $request->provinsi;
        $peserta->kabko_id = $request->kabko ?: null;

        $peserta->save();

        return redirect('/');
    }

    public function hapus($id)
    {
        $data = Peserta::find($id);

        if ($data && $data->foto && file_exists(public_path('uploads/'.$data->foto))) {
            unlink(public_path('uploads/'.$data->foto));
        }

        if ($data) {
            $data->delete();
        }

        return redirect('/');
    }

    public function reset()
    {
        Peserta::truncate();
        return redirect('/');
    }

    public function kabko($id)
    {
        $data = Kabko::where('id_provinsi', $id)->get();
        return response()->json($data);
    }
}