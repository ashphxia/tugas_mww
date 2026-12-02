<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\biodata;
use App\Models\seleksi;
use App\Models\prodi;
use App\Models\data_pendaftar;
use App\Models\pembayaran;
use App\Models\ruang;
use Illuminate\Support\Facades\Auth;


class crud_pendaftaran extends Controller
{
    public function dashboard()
{
    $email = Auth::user()->email;

    $biodata   = biodata::where('email', $email)->first();
    $pendaftar = data_pendaftar::where('email', $email)
                    ->where('status', 1)
                    ->first();

    $biodataLengkap  = $biodata && $biodata->is_complete;
    $sudahDaftar     = (bool) $pendaftar;
    $sudahKonfirmasi = $biodata && $pendaftar
                        && $biodata->confirmed == 1
                        && $pendaftar->confirmed == 1;
    $sudahBayar      = $pendaftar && $pendaftar->pembayaran == 1;

    $semuaSelesai = $biodataLengkap && $sudahDaftar && $sudahKonfirmasi && $sudahBayar;

    $namaRuang = null;
    if ($semuaSelesai && $pendaftar->ruangan) {
        $namaRuang = optional(Ruang::find($pendaftar->ruangan))->nama_ruang;
    }

    return view('dashboard', compact(
        'biodata', 'pendaftar',
        'biodataLengkap', 'sudahDaftar', 'sudahKonfirmasi', 'sudahBayar',
        'semuaSelesai', 'namaRuang'
    ));
}

    public function input_biodata(){
        $biodata = biodata::where('email', Auth::user()->email)->first();
        return view('biodata',compact('biodata'));}

    public function store_biodata(Request $request ){
        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'nik'           => 'required|string|max:16',
            'tanggal_lahir' => 'required|date',
            'gender'        => 'required|in:laki-laki,perempuan',
            'alamat'        => 'required|string',
            'rt'            => 'required|numeric',
            'rw'            => 'required|numeric',
            'kelurahan'     => 'required|string',
            'kecamatan'     => 'required|string',
            'agama'         => 'required|string',
            'nomor_hp'      => 'required|string|max:15',
            'confirmed'     => 'required|string'
        ]);

        $validated['email'] = Auth::user()->email;

        biodata::updateOrCreate(
            ['email' => $validated['email']], 
            $validated                        
        );

        return redirect()->route('daftar.seleksi')
            ->with('success', 'Biodata berhasil disimpan!');}


    public function daftar_seleksi()
        {
            $prodi   = Prodi::orderBy('nama_prodi')->get();
            $seleksi = Seleksi::where('status', 1)->get();
            $pendaftar = data_pendaftar::where('email', Auth::user()->email)
                                    ->where('status', 1)
                                    ->first();                   

            return view('daftar', compact('prodi', 'seleksi', 'pendaftar'));
        }

    public function simpan_pendaftaran(Request $request){
            $validated = $request->validate([
            'gelombang'     => 'required|string',
            'jalur'         => 'required|string',
            'Pilihan1'      => 'required|string',
            'Pilihan2'      => 'string|nullable',
            'Pilihan3'      => 'string|nullable']);
            
            $validated['email'] = Auth::user()->email;
            $validated['status']= 1;
            $validated['ruangan']=0;
            $validated['confirmed']=0;
            $validated['pembayaran']=0;

            data_pendaftar::updateOrCreate(
            ['email' => $validated['email']], 
            $validated                        
            );

            return redirect()->route('konfirmasi')
                ->with('success', 'Pilihan pendaftaran berhasil disimpan!');
        }

    public function askconfirmation(){
        $biodata = biodata::where('email', Auth::user()->email)->first();
        $pendaftar = data_pendaftar::where('email', Auth::user()->email)
                                    ->where('status', 1)
                                    ->first();                   

        return view('konfirmasi', compact('biodata', 'pendaftar'));
    }

    public function confirmation(Request $request)
{
    $email = Auth::user()->email;

    $biodata   = biodata::where('email', $email)->first();
    $pendaftar = data_pendaftar::where('email', $email)->where('status', 1)->first();  
    if (!$biodata || !$pendaftar) {
        return redirect()->route('dashboard')
            ->with('error', 'Data biodata / pendaftaran belum lengkap.');
    }

    $biodata->update(['confirmed' => 1]);
    $pendaftar->update(['confirmed' => 1]);

    return redirect()->route('dashboard')
        ->with('success', 'Konfirmasi berhasil!');
}

    public function pembayaran(){
    $pembayaran = pembayaran::where('email', Auth::user()->email)->first();
    return view('pembayaran', compact('pembayaran'));
}

    public function store_pembayaran(Request $request)
{
    $validated = $request->validate([
        'bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $pendaftar = data_pendaftar::where('email', Auth::user()->email)->first();

    if (!$pendaftar) {
        return redirect()->back()->with('error', 'Daftar seleksi dulu!');
    }

    $path = $request->file('bukti')->store('pembayaran', 'public');

    pembayaran::updateOrCreate(
        ['email' => Auth::user()->email],
        [
            'email'     => Auth::user()->email,
            'id_daftar' => $pendaftar->id,
            'path'      => $path,
        ]
    );

    $pendaftar->update(['pembayaran' => 1]);

    // === Penentuan ruangan otomatis (tanpa create) ===
    $gelombang = (string) $pendaftar->gelombang;

    $ruangTerpilih = Ruang::where('gelombang', $gelombang)
        ->whereRaw('(SELECT COUNT(*) FROM data_pendaftar 
                     WHERE data_pendaftar.ruangan = ruang.id
                     AND data_pendaftar.gelombang = ?) < 30', [$gelombang])
        ->orderBy('id')
        ->first();

    if (!$ruangTerpilih) {
        // Tidak ada ruang tersedia untuk gelombang ini
        return redirect()->route('dashboard')
            ->with('error', 'Semua ruang untuk gelombang ' . $gelombang . ' sudah penuh. Hubungi admin.');
    }

    $pendaftar->update(['ruangan' => $ruangTerpilih->id]);

    return redirect()->route('dashboard')
        ->with('success', 'Bukti pembayaran berhasil diupload!');
}
}  
