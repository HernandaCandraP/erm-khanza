<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Session;
use Auth;
use Carbon\Carbon;
use App\Classes\Sekuel;

class FormController extends Controller
{
    public function menurajal(Request $request){
        if($request->tanggal != null){
            $date = date("Y-m-d", strtotime(substr($request->tanggal, 0, 10))); // date('Y-m-d'); //
            $enddate = date("Y-m-d", strtotime(substr($request->tanggal, -10)));
            $tanggalawal = date('d F Y', strtotime($date));
            $tanggalakhir = date('d F Y', strtotime($enddate));
        }else{
            $date = date('Y-m-d');
            $enddate = date('Y-m-d');
            $tanggalawal = date('d F Y', strtotime($date));
            $tanggalakhir = date('d F Y', strtotime($enddate));
        }

        $username = Session::get('username');

        $kdpoli = Session::get('getpoli');
        $awalmedispoli = collect();

        // $pasienaktif = DB::table('reg_periksa as rp')->select('p.no_rkm_medis', DB::raw('count(*) as jumlah'), 'p.nm_pasien')->leftjoin('pasien as p', 'p.no_rkm_medis', '=', 'rp.no_rkm_medis')->where('kd_dokter', $username)->groupby('no_rkm_medis')->orderby('jumlah', 'desc')->take(10)->get();

        $pasienterakhir = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts', 'a.status_poli', 'penjab.png_jawab', 'c.nm_dokter', 'kel.nm_kel', 'kec.nm_kec', 'b.alamat', 'b.no_peserta')
        ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
        ->leftjoin('kelurahan as kel', 'kel.kd_kel', '=', 'b.kd_kel')
        ->leftjoin('kecamatan as kec', 'kec.kd_kec', '=', 'b.kd_kec')
        ->leftjoin('dokter as c', 'a.kd_dokter', '=', 'c.kd_dokter')
        ->leftjoin('penjab as penjab', 'penjab.kd_pj', '=', 'a.kd_pj')
        ->where('a.kd_dokter', $username)
        ->where('a.kd_poli','!=', 'U0013')
        ->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')->orderby('a.no_rawat', 'asc')->get();

        $ceksoapdokter = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.nip as petugasrs')->distinct()
        ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
        ->leftjoin('pemeriksaan_ralan as pr', 'a.no_rawat','=', 'pr.no_rawat')
        ->where('a.kd_dokter', $username)
        ->where('a.kd_poli','!=', 'U0013')
        ->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
        ->where('pr.nip', '=', $username)
        ->orderby('a.jam_reg', 'desc')->get();

        if($kdpoli == 'U0003'){ //bedah
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_ralan_bedah as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }elseif($kdpoli == 'U0004'){ //anak
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_ralan_anak as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }elseif($kdpoli == 'U0005'){ //dalam
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_ralan_penyakit_dalam as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }elseif($kdpoli == 'U0006'){ //kandungan
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_ralan_kandungan as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }elseif($kdpoli == 'U0007'){ //mata
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_ralan_mata as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }elseif($kdpoli == 'U0008'){ //saraf
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_ralan_neurologi as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }elseif($kdpoli == 'U0009'){ //paru
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_ralan_paru as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }elseif($kdpoli == 'U0017'){ //jantung
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_ralan_jantung as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }elseif($kdpoli == '-'){ //IGD
            $awalmedispoli = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts','pr.kd_dokter as petugasrs')->distinct()
                ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
                ->leftjoin('penilaian_medis_igd as pr', 'a.no_rawat','=', 'pr.no_rawat')
                ->where('a.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])->where('a.status_lanjut', 'Ralan')
                ->where('pr.kd_dokter', '=', $username)
                ->orderby('a.jam_reg', 'desc')->get();
        }

        foreach ($pasienterakhir as $key => $value) {
            $pasienterakhir[$key]->stts = "Belum";
            if($ceksoapdokter->isNotEmpty()){
                foreach ($ceksoapdokter as $keysoap => $soapsudah) {
                    if($value->no_rawat == $soapsudah->no_rawat){
                        $pasienterakhir[$key]->stts = "Sudah";
                    }
                }
            }
            if($awalmedispoli->isNotEmpty()){
                foreach ($awalmedispoli as $keysoap => $amedis) {
                    if($value->no_rawat == $amedis->no_rawat){
                        $pasienterakhir[$key]->stts = "Sudah";
                    }
                }
            }
        }

        $rujukaninternal = DB::table('reg_periksa as a')->select('a.no_rawat', 'b.no_rkm_medis', 'b.nm_pasien', 'a.stts', 'p.nm_poli')
        ->leftjoin('pasien as b', 'a.no_rkm_medis', '=', 'b.no_rkm_medis')
        ->leftjoin('rujukan_internal_poli as int', 'int.no_rawat', '=', 'a.no_rawat')
        ->leftjoin('poliklinik as p', 'p.kd_poli', '=', 'a.kd_poli')
        ->where('int.kd_dokter', $username)->whereBetween('a.tgl_registrasi', [$date, $enddate])
        ->orderby('a.jam_reg', 'desc')->get();

        return view('form/list-rajal', [
            'rujukaninternal' => $rujukaninternal,
            'pasienterakhir' => $pasienterakhir,
            'tanggalawal' => $tanggalawal,
            'tanggalakhir' => $tanggalakhir,
        ]);
    }

    public function formsoap(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');


        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'a.tgl_registrasi', 'a.kd_poli', 'int.kd_dokter as internal')
            // ->leftjoin('rujukan_internal_poli as int', 'int.no_rawat', '=', 'a.no_rawat')
            ->leftJoin('rujukan_internal_poli as int', function($leftJoin)use($kd_dokter)
            {
                $leftJoin->on('a.no_rawat', '=', 'int.no_rawat');
                $leftJoin->on(DB::raw('int.kd_dokter'), '=', DB::raw("'".$kd_dokter."'"));
            })
            ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('a.no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;
        $kdpoli = $detailpasien[0]->kd_poli;

        // dd($detailpasien);

        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
            ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
            ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
            ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
            ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        // dd($detailpasien);

        // get list semua dokter
        // $listdokter = DB::table('dokter')->where('status', '1')->get();

        if ($no_rawat != null && $request->tgl_perawatan != null && $request->jam_rawat != null) {
            $data = DB::table('pemeriksaan_ralan')->select('pemeriksaan_ralan.*', 'pegawai.nama')->where([['no_rawat', '=',$no_rawat], ['tgl_perawatan', '=',$request->tgl_perawatan], ['jam_rawat', '=',$request->jam_rawat]])->leftjoin('pegawai', 'pegawai.nik', 'pemeriksaan_ralan.nip')->first();
            $data->tgl_perawatan_lama = $request->tgl_perawatan;
            $data->jam_rawat_lama = $request->jam_rawat;
        }else{
            $data = DB::table('pemeriksaan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tgl_perawatan', 'DESC')->orderBy('jam_rawat', 'DESC')->first();
            // cek apakah ada data di pemeriksaan ralan, jika tidak maka ambil data pemeriksaan lain
            if($data != null){
                foreach ($data as $key => $value) {
                    // ambil data ttv sebelumnya

                    // dokter yang meminta data soap diambil semua dari riwayat petugas
                    // if($kd_dokter == '0058' || $kd_dokter == '0087' || $kd_dokter == 'dokteragus' || $kd_dokter == '0060'){
                        if($key == 'penilaian' || $key == 'rtl'){
                            $data->$key = "";
                        }else{
                            $data->$key = $value;
                        }
                    // }else{
                    //     if($key == 'suhu_tubuh' || $key == 'tensi' || $key == 'nadi' || $key == 'respirasi' || $key == 'tinggi' || $key == 'berat' || $key == 'spo2' || $key == 'gcs' || $key == 'lingkar_perut' || $key == 'alergi' ){
                    //         $data->$key = $value;
                    //     }else{
                    //         $data->$key = "";
                    //     }
                    // }
                }
            }else{
                $data = $data = DB::table('pemeriksaan_ralan')->first();
                foreach ($data as $key => $value) {
                    $data->$key = "";
                }
            }

            // ambil riwayat alergi
            $sekuel = new Sekuel();
            $data->alergi = $sekuel->getAlergi($request->no_rawat);

            // dd($alergi, $riwayatalergi);
            $data->nip = $kd_dokter;
            $data->nama = Auth::guard('pegawai')->user()->nama;
        }

        // ambil obat terakhir
        $listnorawat = DB::table('reg_periksa')->select('no_rawat')
            ->where('no_rkm_medis', $detailpasien[0]->no_rkm_medis)
            ->where('kd_poli','!=','IGDK')
            ->orderby('tgl_registrasi', 'DESC')->limit(10)->get();

        $arraylistnorawat = [];
        foreach ($listnorawat as $key => $value) {
            array_push($arraylistnorawat, $value->no_rawat);
        }

        // ambil seluruh riwayat resep
        $datalistnorawatlengkap = DB::table('resep_obat as ro')->select('ro.no_resep', 'ro.no_rawat', 'ro.status', 'rd.*', 'db.nama_brng', 'db.letak_barang', 'db.ralan', 'gb.stok')
            ->join('resep_dokter as rd', 'rd.no_resep','=', 'ro.no_resep')
            ->leftjoin('databarang as db', 'db.kode_brng', '=', 'rd.kode_brng')
            ->leftjoin('gudangbarang as gb', 'gb.kode_brng','=', 'rd.kode_brng')
            ->where('gb.stok', '>', '0')
            ->orderby('ro.no_resep', 'DESC')
            ->where('ro.status', 'ralan')
            ->whereIn('ro.no_rawat', $arraylistnorawat)->get();

        // ambil total obat per resep untuk menghitung colspan
        $datalistnorawatperresep = DB::table('resep_obat as ro')->select('ro.no_resep','dr.nm_dokter', DB::raw('count(*) as total'))
            ->join('resep_dokter as rd', 'rd.no_resep','=', 'ro.no_resep')
            ->leftjoin('dokter as dr', 'dr.kd_dokter','=', 'ro.kd_dokter')
            ->orderby('ro.no_resep', 'DESC')
            ->groupby('ro.no_resep')
            ->where('ro.status', 'ralan')
            ->whereIn('ro.no_rawat', $arraylistnorawat)->get();

        $getsps = Session::get('nm_sps');
        $getimage = '';
        if($getsps == 'Bedah'){
            $getimage = 'image/LokalisOrtho.png';
        }elseif($getsps == 'Paru'){
            $getimage = 'image/LokalisParu.png';
        }elseif($getsps == 'Syaraf' || $getsps == 'Anak' || $getsps == 'Dalam'|| $getsps == 'Obsgyn'){
            $getimage = 'image/semua.png';
        }elseif($getsps == 'Mata' ){
            $getimage = 'image/mata.png';
        }elseif($getsps == 'Jantung' ){
            $getimage = 'image/jantung.jpg';
        }else{
            // dd('gambar belum ada');
        }

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'a.total_byr', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'a.total_byr')->where('status', '1')->get();

        // $jnspenyakit = DB::table('penyakit as p')->select('p.kd_penyakit', 'p.nm_penyakit')->orderby('kd_penyakit', 'ASC')->get();
        $metoderacik = DB::table('metode_racik as mr')->select('mr.*')->get();
        $dataperformula = DB::table('formula_obat as fo')->select('fo.kode_formula', DB::raw('count(*) as total'))
            ->orderby('fo.kode_formula', 'ASC')
            ->groupby('fo.kode_formula')
            ->where('fo.kd_poli', $kdpoli)->get();

        $formula = DB::table('formula_obat as fo')->select('fo.*', 'db.nama_brng', 'db.letak_barang', 'db.ralan', 'gb.stok')
            ->leftjoin('databarang as db', 'db.kode_brng', '=', 'fo.kode_brng')
            ->leftjoin('gudangbarang as gb', 'gb.kode_brng','=', 'fo.kode_brng')
            ->where('gb.kd_bangsal', 'AP')
            ->where('fo.kd_poli', $kdpoli)->get();


        $sekuel = new Sekuel();
        list($riwayatlab, $riwayatdelatillab) = $sekuel->riwayatlab($request->no_rawat);
        list($pasienrad, $hasilrad, $getgambar, $grouprad) = $sekuel->riwayatrad($request->no_rawat);
        list($riwayatekg) = $sekuel->riwayatekg($request->no_rawat);
        list($riwayatberkas) = $sekuel->riwayatberkas($detailpasien[0]->no_rkm_medis);

        return view('form/soap', [
            'detailpasien' => $detailpasien,
            'data' => $data,
            'getimage' => $getimage,
            'resepdokter' => $resepdokter,
            'status' => $request->status,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'no_rawat' => $no_rawat,
            'datalistnorawatperresep' => $datalistnorawatperresep,
            'datalistnorawatlengkap' => $datalistnorawatlengkap,
            'metoderacik' => $metoderacik,
            'dataperformula' => $dataperformula,
            'formula' => $formula,
            'riwayatlab' => $riwayatlab,
            'riwayatdelatillab' => $riwayatdelatillab,
            'pasienrad' => $pasienrad,
            'getgambar' => $getgambar,
            'hasilrad' => $hasilrad,
            'grouprad' => $grouprad,
            'riwayatekg' => $riwayatekg,
            'riwayatberkas' => $riwayatberkas,
        ]);
    }

    public function resepracikan(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');


        $metoderacik = DB::table('metode_racik as mr')->select('mr.*')->get();


        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'a.tgl_registrasi', 'a.kd_poli', 'int.kd_dokter as internal')
            // ->leftjoin('rujukan_internal_poli as int', 'int.no_rawat', '=', 'a.no_rawat')
            ->leftJoin('rujukan_internal_poli as int', function($leftJoin)use($kd_dokter)
            {
                $leftJoin->on('a.no_rawat', '=', 'int.no_rawat');
                $leftJoin->on(DB::raw('int.kd_dokter'), '=', DB::raw("'".$kd_dokter."'"));
            })
            ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('a.no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;
        $kdpoli = $detailpasien[0]->kd_poli;

        // dd($detailpasien);

        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
            ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
            ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
            ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
            ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        // dd($detailpasien);

        // get list semua dokter
        // $listdokter = DB::table('dokter')->where('status', '1')->get();

        if ($no_rawat != null && $request->tgl_perawatan != null && $request->jam_rawat != null) {
            $data = DB::table('pemeriksaan_ralan')->select('pemeriksaan_ralan.*', 'pegawai.nama')->where([['no_rawat', '=',$no_rawat], ['tgl_perawatan', '=',$request->tgl_perawatan], ['jam_rawat', '=',$request->jam_rawat]])->leftjoin('pegawai', 'pegawai.nik', 'pemeriksaan_ralan.nip')->first();
            $data->tgl_perawatan_lama = $request->tgl_perawatan;
            $data->jam_rawat_lama = $request->jam_rawat;
        }else{
            $data = DB::table('pemeriksaan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tgl_perawatan', 'DESC')->orderBy('jam_rawat', 'DESC')->first();
            // cek apakah ada data di pemeriksaan ralan, jika tidak maka ambil data pemeriksaan lain
            if($data != null){
                foreach ($data as $key => $value) {
                    // ambil data ttv sebelumnya

                    // dokter yang meminta data soap diambil semua dari riwayat petugas
                    // if($kd_dokter == '0058' || $kd_dokter == '0087' || $kd_dokter == 'dokteragus' || $kd_dokter == '0060'){
                        if($key == 'penilaian' || $key == 'rtl'){
                            $data->$key = "";
                        }else{
                            $data->$key = $value;
                        }
                    // }else{
                    //     if($key == 'suhu_tubuh' || $key == 'tensi' || $key == 'nadi' || $key == 'respirasi' || $key == 'tinggi' || $key == 'berat' || $key == 'spo2' || $key == 'gcs' || $key == 'lingkar_perut' || $key == 'alergi' ){
                    //         $data->$key = $value;
                    //     }else{
                    //         $data->$key = "";
                    //     }
                    // }
                }
            }else{
                $data = $data = DB::table('pemeriksaan_ralan')->first();
                foreach ($data as $key => $value) {
                    $data->$key = "";
                }
            }

            $data->nip = $kd_dokter;
            $data->nama = Auth::guard('pegawai')->user()->nama;
        }

        // ambil obat terakhir
        $listnorawat = DB::table('reg_periksa')->select('no_rawat')
            ->where('no_rkm_medis', $detailpasien[0]->no_rkm_medis)
            ->where('kd_poli', $kdpoli)
            ->orderby('tgl_registrasi', 'DESC')->limit(10)->get();

        $arraylistnorawat = [];
        foreach ($listnorawat as $key => $value) {
            array_push($arraylistnorawat, $value->no_rawat);
        }

        // ambil seluruh riwayat resep
        $datalistnorawatlengkap = DB::table('resep_obat as ro')->select('ro.no_resep', 'ro.no_rawat', 'ro.status', 'rd.*', 'db.nama_brng', 'db.ralan', 'gb.stok')
            ->join('resep_dokter as rd', 'rd.no_resep','=', 'ro.no_resep')
            ->leftjoin('databarang as db', 'db.kode_brng', '=', 'rd.kode_brng')
            ->leftjoin('gudangbarang as gb', 'gb.kode_brng','=', 'rd.kode_brng')
            ->where('gb.stok', '>', '0')
            ->orderby('ro.no_resep', 'DESC')
            ->where('ro.status', 'ralan')
            ->whereIn('ro.no_rawat', $arraylistnorawat)->get();

        // ambil total obat per resep untuk menghitung colspan
        $dataperformula = DB::table('formula_obat as fo')->select('fo.kode_formula', DB::raw('count(*) as total'))
            ->orderby('fo.kode_formula', 'ASC')
            ->groupby('fo.kode_formula')
            ->where('fo.kd_poli', $kdpoli)->get();

        $formula = DB::table('formula_obat as fo')->select('fo.*', 'db.nama_brng', 'db.letak_barang', 'db.ralan', 'gb.stok')
            ->leftjoin('databarang as db', 'db.kode_brng', '=', 'fo.kode_brng')
            ->leftjoin('gudangbarang as gb', 'gb.kode_brng','=', 'fo.kode_brng')
            ->where('gb.kd_bangsal', 'AP')
            ->where('fo.kd_poli', $kdpoli)->get();
        // dd($dataperformula);

        return view('form/resepracikan', [
            'metoderacik' => $metoderacik,
            'detailpasien' => $detailpasien,
            'data' => $data,
            'resepdokter' => $resepdokter,
            'status' => $request->status,
            'no_rawat' => $no_rawat,
            // 'datalistnorawatperresep' => $datalistnorawatperresep,
            'dataperformula' => $dataperformula,
            'formula' => $formula
        ]);
    }

    public function rincianbiaya(Request $request){
        //biaya radiologi
        $biayarad = DB::table('periksa_radiologi as pr')->select('pr.*', 'jpr.nm_perawatan', DB::raw('count(*) as total'))
            ->leftjoin('jns_perawatan_radiologi as jpr', 'jpr.kd_jenis_prw', '=', 'pr.kd_jenis_prw')
            ->where('pr.no_rawat', $request->no_rawat)
            ->orderBy('jpr.nm_perawatan', 'DESC')
            ->groupBy('pr.kd_jenis_prw')
            ->get();

        // Bacaan Rad
        $bacaanrad = DB::table('hasil_radiologi')->where('no_rawat', $request->no_rawat)->orderBy('tgl_periksa', 'DESC')->get();

        $getgambar = DB::table('gambar_radiologi')->where('no_rawat', $request->no_rawat)->orderBy('tgl_periksa', 'DESC')->get();

        $gambarrad = [];
        if($getgambar->isNotEmpty()){
            foreach ($getgambar as $key => $value) {
                $gambarrad[] = str_replace("simrs-rsba", "", env('APP_URL')) .'budiasih/radiologi/'. $value->lokasi_gambar;
            }
        }

        // biaya lab
        $biayalab = DB::table('periksa_lab as pl')->select('pl.*', 'jpl.nm_perawatan', DB::raw('count(*) as total'))
            ->leftjoin('jns_perawatan_lab as jpl', 'jpl.kd_jenis_prw', '=', 'pl.kd_jenis_prw')
            ->where('pl.no_rawat', $request->no_rawat)
            ->orderBy('jpl.nm_perawatan', 'DESC')
            ->groupBy('pl.kd_jenis_prw')
            ->get();

        // bacaan lab
        $bacaanlab =  DB::table('detail_periksa_lab as detail')->select('detail.*', 'jpl.nm_perawatan', 'b.pemeriksaan', 'b.satuan')
            ->leftjoin('jns_perawatan_lab as jpl', 'jpl.kd_jenis_prw', '=', 'detail.kd_jenis_prw')
            ->leftjoin('template_laboratorium as b', 'b.id_template', '=', 'detail.id_template')
            ->orderBy('jpl.nm_perawatan', 'DESC')
            ->where('no_rawat', $request->no_rawat)
            ->get();

        // biaya obat
        $biayaobat = DB::table('detail_pemberian_obat as dpo')->select('dpo.*', 'db.nama_brng')
            ->leftjoin('databarang as db', 'db.kode_brng', '=', 'dpo.kode_brng')
            ->where('dpo.no_rawat', $request->no_rawat)
            ->orderBy('db.nama_brng', 'DESC')
            ->get();

        // biaya penanganan dokter
        $biayapenanganandr = DB::table('rawat_jl_dr as dr')->select('dr.*', 'jns.nm_perawatan', DB::raw('count(*) as total'))
            ->leftjoin('jns_perawatan as jns', 'dr.kd_jenis_prw','=', 'jns.kd_jenis_prw')
            ->where('dr.no_rawat',  $request->no_rawat)
            ->orderBy('jns.nm_perawatan', 'DESC')
            ->groupBy('jns.kd_jenis_prw')
            ->get();

        // biaya penanganan perawat
        $biayapenangananpr = DB::table('rawat_jl_pr as pr')->select('pr.*', 'jns.nm_perawatan', DB::raw('count(*) as total'))
            ->leftjoin('jns_perawatan as jns', 'pr.kd_jenis_prw','=', 'jns.kd_jenis_prw')
            ->where('pr.no_rawat',  $request->no_rawat)
            ->orderBy('jns.nm_perawatan', 'DESC')
            ->groupBy('jns.kd_jenis_prw')
            ->get();

        // biaya administrasi
        $detailpasien = DB::table('reg_periksa as a')->select('a.biaya_reg','b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        // dd($request->all());
        $hargatotal = 0;
        foreach($biayarad as $key => $value) {
            // print($value->nm_perawatan . "|| biaya : ". $value->biaya . "|| Total : ". $value->total ."|| Harga Total : ". $value->total * $value->biaya. "<br>");
            $hargatotal += $value->total * $value->biaya;
        }

        foreach($biayalab as $key => $value) {
            // print($value->nm_perawatan . "|| biaya : ". $value->biaya . "|| Total : ". $value->total ."|| Harga Total : ". $value->total * $value->biaya. "<br>");
            $hargatotal += $value->total * $value->biaya;
        }

        foreach($biayaobat as $key => $value) {
            // print($value->nama_brng . "|| harga : ". $value->biaya_obat ."|| Jumlah : ". $value->jml ."|| Harga Total : ". $value->total. "<br>");
            $hargatotal += $value->total;
        }

        foreach($biayapenanganandr as $key => $value) {
            // print($value->nm_perawatan . "|| harga : ". $value->biaya_rawat ."|| Jumlah : ". $value->total ."|| Harga Total : ". $value->total * $value->biaya_rawat. "<br>");
            $hargatotal += $value->total * $value->biaya_rawat;
        }

        foreach($biayapenangananpr as $key => $value) {
            // print($value->nm_perawatan . "|| harga : ". $value->biaya_rawat ."|| Jumlah : ". $value->total ."|| Harga Total : ". $value->total * $value->biaya_rawat. "<br>");
            $hargatotal += $value->total * $value->biaya_rawat;
        }

        $hargatotal += $detailpasien[0]->biaya_reg;

        // dd($bacaanlab, $hargatotal);

        return view('form/rincianbiaya', [
            'detailpasien' => $detailpasien,
            'biayarad' => $biayarad,
            'biayalab' => $biayalab,
            'biayaobat' => $biayaobat,
            'biayapenanganandr' => $biayapenanganandr,
            'biayapenangananpr' => $biayapenangananpr,
            'hargatotal' => $hargatotal,
            'bacaanrad' => $bacaanrad,
            'bacaanlab' => $bacaanlab,
            'gambarrad' => $gambarrad,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjawalmedisparu(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_ralan_paru')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianralanparu = DB::table('penilaian_medis_ralan_paru')->select('penilaian_medis_ralan_paru.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_ralan_paru.kd_dokter')->first();
        }else{
            $penilaianralanparu = DB::table('penilaian_medis_ralan_paru')->first();
            foreach ($penilaianralanparu as $key => $value) {
                $penilaianralanparu->$key = "";
            }
            $penilaianralanparu->kd_dokter = $kd_dokter;
            $penilaianralanparu->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan umum
            $ambilttv = DB::table('penilaian_awal_keperawatan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();
            if($ambilttv != null){
                $penilaianralanparu->suhu = $ambilttv->suhu;
                $penilaianralanparu->td = $ambilttv->td;
                $penilaianralanparu->nadi = $ambilttv->nadi;
                $penilaianralanparu->rr = $ambilttv->rr;
                $penilaianralanparu->bb = $ambilttv->bb;
                $penilaianralanparu->gcs = $ambilttv->gcs;
            }

            // dd($penilaianralanparu, $ambilttv);
        }

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'a.total_byr', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'a.total_byr')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
        ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
        ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
        ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
        ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        return view('form/rjawalmedisparu', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'penilaianralanparu' => $penilaianralanparu,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjawalmedisbedah (Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_ralan_bedah')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianralanbedah = DB::table('penilaian_medis_ralan_bedah')->select('penilaian_medis_ralan_bedah.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_ralan_bedah.kd_dokter')->first();
        }else{
            $penilaianralanbedah = DB::table('penilaian_medis_ralan_bedah')->first();
            foreach ($penilaianralanbedah as $key => $value) {
                $penilaianralanbedah->$key = "";
            }
            $penilaianralanbedah->kd_dokter = $kd_dokter;
            $penilaianralanbedah->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan ralan
            $ambilttv = DB::table('penilaian_awal_keperawatan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();
            // dd($ambilttv);
            if($ambilttv != null){
                $penilaianralanbedah->suhu = $ambilttv->suhu;
                $penilaianralanbedah->td = $ambilttv->td;
                $penilaianralanbedah->nadi = $ambilttv->nadi;
                $penilaianralanbedah->rr = $ambilttv->rr;
                $penilaianralanbedah->bb = $ambilttv->bb;
                $penilaianralanbedah->gcs = $ambilttv->gcs;
                $penilaianralanbedah->keluhan_utama = $ambilttv->keluhan_utama;
            }
        }
        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
        ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
        ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
        ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
        ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        return view('form/rjawalmedisbedah', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'penilaianralanbedah' => $penilaianralanbedah,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjawalmedisobsgyn (Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');
        $ambilttv = DB::table('penilaian_awal_keperawatan_kebidanan')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_ralan_kandungan')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianralanobsgyn = DB::table('penilaian_medis_ralan_kandungan')->select('penilaian_medis_ralan_kandungan.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_ralan_kandungan.kd_dokter')->first();
        }else{
            $penilaianralanobsgyn = DB::table('penilaian_medis_ralan_kandungan')->first();
            foreach ($penilaianralanobsgyn as $key => $value) {
                $penilaianralanobsgyn->$key = "";
            }
            $penilaianralanobsgyn->kd_dokter = $kd_dokter;
            $penilaianralanobsgyn->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan kebidanan
            // $ambilttv = DB::table('penilaian_awal_keperawatan_kebidanan')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();
            if($ambilttv != null){
                $penilaianralanobsgyn->td = $ambilttv->td;
                $penilaianralanobsgyn->nadi = $ambilttv->nadi;
                $penilaianralanobsgyn->rr = $ambilttv->rr;
                $penilaianralanobsgyn->suhu = $ambilttv->suhu;
                $penilaianralanobsgyn->gcs = $ambilttv->gcs;
                $penilaianralanobsgyn->bb = $ambilttv->bb;
                $penilaianralanobsgyn->tb = $ambilttv->tb;
                $penilaianralanobsgyn->tfu = $ambilttv->tfu;
                $penilaianralanobsgyn->tbj = $ambilttv->tbj;
                $penilaianralanobsgyn->his = $ambilttv->his;
                $penilaianralanobsgyn->djj = $ambilttv->bjj;
            }
        }

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
            ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
            ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
            ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
            ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        return view('form/rjawalmedisobsgyn', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'penilaianralanobsgyn' => $penilaianralanobsgyn,
            'no_rawat' => $no_rawat,
            'ambilttv' => $ambilttv
        ]);
    }

    public function rjawalmedissyaraf (Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_ralan_neurologi')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianralansyaraf = DB::table('penilaian_medis_ralan_neurologi')->select('penilaian_medis_ralan_neurologi.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_ralan_neurologi.kd_dokter')->first();
        }else{
            $penilaianralansyaraf = DB::table('penilaian_medis_ralan_neurologi')->first();
            foreach ($penilaianralansyaraf as $key => $value) {
                $penilaianralansyaraf->$key = "";
            }
            $penilaianralansyaraf->kd_dokter = $kd_dokter;
            $penilaianralansyaraf->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan umum
            $ambilttv = DB::table('penilaian_awal_keperawatan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();
            if($ambilttv != null){
                $penilaianralansyaraf->suhu = $ambilttv->suhu;
                $penilaianralansyaraf->td = $ambilttv->td;
                $penilaianralansyaraf->nadi = $ambilttv->nadi;
                $penilaianralansyaraf->rr = $ambilttv->rr;
                $penilaianralansyaraf->bb = $ambilttv->bb;
                $penilaianralansyaraf->gcs = $ambilttv->gcs;
            }
        }
        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
        ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
        ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
        ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
        ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        return view('form/rjawalmedissyaraf', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'penilaianralansyaraf' => $penilaianralansyaraf,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjawalmedisanak (Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_ralan_anak')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianralananak = DB::table('penilaian_medis_ralan_anak')->select('penilaian_medis_ralan_anak.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_ralan_anak.kd_dokter')->first();
        }else{
            $penilaianralananak = DB::table('penilaian_medis_ralan_anak')->first();
            foreach ($penilaianralananak as $key => $value) {
                $penilaianralananak->$key = "";
            }
            $penilaianralananak->kd_dokter = $kd_dokter;
            $penilaianralananak->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan anak
            $ambilttv = DB::table('penilaian_awal_keperawatan_ralan_bayi')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();
            if($ambilttv != null){
                $penilaianralananak->suhu = $ambilttv->suhu;
                $penilaianralananak->td = $ambilttv->td;
                $penilaianralananak->nadi = $ambilttv->nadi;
                $penilaianralananak->rr = $ambilttv->rr;
                $penilaianralananak->bb = $ambilttv->bb;
                $penilaianralananak->tb = $ambilttv->tb;
                $penilaianralananak->gcs = $ambilttv->gcs;
            }
            // dd($ambilttv, $penilaianralananak);
        }

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
            ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
            ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
            ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
            ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        return view('form/rjawalmedisanak', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'penilaianralananak' => $penilaianralananak,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjawalmedismata (Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_ralan_mata')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianralanmata = DB::table('penilaian_medis_ralan_mata')->select('penilaian_medis_ralan_mata.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_ralan_mata.kd_dokter')->first();
        }else{
            $penilaianralanmata = DB::table('penilaian_medis_ralan_mata')->first();
            foreach ($penilaianralanmata as $key => $value) {
                $penilaianralanmata->$key = "";
            }
            $penilaianralanmata->kd_dokter = $kd_dokter;
            $penilaianralanmata->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan umum
            $ambilttv = DB::table('penilaian_awal_keperawatan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();
            if($ambilttv != null){
                $penilaianralanmata->suhu = $ambilttv->suhu;
                $penilaianralanmata->td = $ambilttv->td;
                $penilaianralanmata->nadi = $ambilttv->nadi;
                $penilaianralanmata->rr = $ambilttv->rr;
                $penilaianralanmata->bb = $ambilttv->bb;
            }
            // dd($ambilttv, $penilaianralanmata);
        }

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
        ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
        ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
        ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
        ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        return view('form/rjawalmedismata', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'penilaianralanmata' => $penilaianralanmata,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjawalmedisdalam (Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_ralan_penyakit_dalam')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianralandalam = DB::table('penilaian_medis_ralan_penyakit_dalam')->select('penilaian_medis_ralan_penyakit_dalam.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_ralan_penyakit_dalam.kd_dokter')->first();
        }else{
            $penilaianralandalam = DB::table('penilaian_medis_ralan_penyakit_dalam')->first();
            foreach ($penilaianralandalam as $key => $value) {
                $penilaianralandalam->$key = "";
            }
            $penilaianralandalam->kd_dokter = $kd_dokter;
            $penilaianralandalam->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan umum
            $ambilttv = DB::table('penilaian_awal_keperawatan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();
            // dd($ambilttv);
            if($ambilttv != null){
                $penilaianralandalam->suhu = $ambilttv->suhu;
                $penilaianralandalam->td = $ambilttv->td;
                $penilaianralandalam->nadi = $ambilttv->nadi;
                $penilaianralandalam->rr = $ambilttv->rr;
                $penilaianralandalam->bb = $ambilttv->bb;
                $penilaianralandalam->gcs = $ambilttv->gcs;
                $penilaianralandalam->keluhan_utama = $ambilttv->keluhan_utama;
            }
            // dd($ambilttv, $penilaianralandalam);
        }

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
        ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
        ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
        ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
        ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        return view('form/rjawalmedisdalam', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'penilaianralandalam' => $penilaianralandalam,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjawalmedisjantung (Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_ralan_jantung')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianmedisralan = DB::table('penilaian_medis_ralan_jantung')->select('penilaian_medis_ralan_jantung.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_ralan_jantung.kd_dokter')->first();
        }else{
            $penilaianmedisralan = DB::table('penilaian_medis_ralan_jantung')->first();
            foreach ($penilaianmedisralan as $key => $value) {
                $penilaianmedisralan->$key = "";
            }
            $penilaianmedisralan->kd_dokter = $kd_dokter;
            $penilaianmedisralan->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan umum
            $ambilttv = DB::table('penilaian_awal_keperawatan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tanggal', 'DESC')->first();
            // dd($ambilttv);
            if($ambilttv != null){
                $penilaianmedisralan->suhu = $ambilttv->suhu;
                $penilaianmedisralan->td = $ambilttv->td;
                $penilaianmedisralan->nadi = $ambilttv->nadi;
                $penilaianmedisralan->rr = $ambilttv->rr;
                $penilaianmedisralan->bb = $ambilttv->bb;
                $penilaianmedisralan->gcs = $ambilttv->gcs;
                $penilaianmedisralan->keluhan_utama = $ambilttv->keluhan_utama;
            }
            // dd($ambilttv, $penilaianmedisralan);
        }

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
        ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
        ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
        ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
        ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        $sekuel = new Sekuel();
        $penilaianmedisralan->alergi = $sekuel->getAlergi($request->no_rawat);

        return view('form/rjawalmedisjantung', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'penilaianmedisralan' => $penilaianmedisralan,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjawalmedisumum (Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('penilaian_medis_igd')->where('no_rawat', '=', $no_rawat)->exists()) {
            $penilaianralanumum = DB::table('penilaian_medis_igd')->select('penilaian_medis_igd.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'penilaian_medis_igd.kd_dokter')->first();
        }else{
            $penilaianralanumum = DB::table('penilaian_medis_igd')->first();
            foreach ($penilaianralanumum as $key => $value) {
                $penilaianralanumum->$key = "";
            }
            $penilaianralanumum->kd_dokter = $kd_dokter;
            $penilaianralanumum->nama = Auth::guard('pegawai')->user()->nama;

            // ambil data ttv dari keperawatan umum
            $ambilttv = DB::table('pemeriksaan_ralan')->where('no_rawat', $request->no_rawat)->orderBy('tgl_perawatan', 'DESC')->orderBy('jam_rawat', 'DESC')->first();
            if($ambilttv != null){
                $penilaianralanumum->suhu = $ambilttv->suhu_tubuh;
                $penilaianralanumum->td = $ambilttv->tensi;
                $penilaianralanumum->nadi = $ambilttv->nadi;
                $penilaianralanumum->rr = $ambilttv->respirasi;
                $penilaianralanumum->bb = $ambilttv->berat;
                $penilaianralanumum->gcs = $ambilttv->gcs;
            }
        }

        // dd($penilaianralanumum);

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();
        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();
        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
            ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
            ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
            ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
            ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        $sekuel = new Sekuel();
        $getResep = $sekuel->getResep($detailpasien[0]->no_rkm_medis);
        list($datalistnorawatlengkap, $datalistnorawatperresep) = $getResep;

        return view('form/rjawalmedisumum', [
            'detailpasien' => $detailpasien,
            // 'listdokter' => $listdokter,
            'jnsperawatanlab' => $jnsperawatanlab,
            'jnsperawatanrad' => $jnsperawatanrad,
            'resepdokter' => $resepdokter,
            'nmpoli' => $nmpoli,
            'penilaianralanumum' => $penilaianralanumum,
            'no_rawat' => $no_rawat,
            'datalistnorawatperresep' => $datalistnorawatperresep,
            'datalistnorawatlengkap' => $datalistnorawatlengkap
        ]);
    }

    public function rjpenanganandokter(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        $jnspenanganan = DB::table('jns_perawatan as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->where('total_byrdr', '>', '0')->orderby('a.nm_perawatan', 'ASC')->get();

        $getpenanganandr = DB::table('rawat_jl_dr as dr')->select('dr.*','p.nama', 'jns.nm_perawatan')
            ->leftjoin('pegawai as p', 'dr.kd_dokter','=', 'p.nik')
            ->leftjoin('jns_perawatan as jns', 'dr.kd_jenis_prw','=', 'jns.kd_jenis_prw')
            ->where('no_rawat', $no_rawat)->get();

        return view('form/rjpenanganandokter', [
            'detailpasien' => $detailpasien,
            'jnspenanganan' => $jnspenanganan,
            'getpenanganandr' => $getpenanganandr,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjdiagnosa(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        $jnspenanganan = DB::table('jns_perawatan as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->where('total_byrdr', '>', '0')->orderby('a.nm_perawatan', 'ASC')->get();

        $diagnosapasien = DB::table('diagnosa_pasien as dp')->select('dp.*','p.nm_penyakit')
            ->leftjoin('penyakit as p', 'dp.kd_penyakit','=', 'p.kd_penyakit')
            ->where('dp.no_rawat', $no_rawat)->get();

        return view('form/rjdiagnosa', [
            'detailpasien' => $detailpasien,
            'jnspenanganan' => $jnspenanganan,
            'diagnosapasien' => $diagnosapasien,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjresume(Request $request){
         // get session nama & kode poli
         $kd_dokter = Session::get('username');
         $kdpoli = Session::get('getpoli');
         $nmpoli = Session::get('nmpoli');

         $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
         $no_rawat = $request->no_rawat;

        $cekriwayatresume = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
            ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
            ->join('resume_pasien as c', 'a.no_rawat','=', 'c.no_rawat')
            ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
            ->where('a.no_rawat', $request->no_rawat)->count();

        if (DB::table('resume_pasien')->where('no_rawat', '=', $no_rawat)->exists()) {
            $dataresume = DB::table('resume_pasien')->select('resume_pasien.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'resume_pasien.kd_dokter')->first();
        }else{
            $cekawalmedispoli = null;
            $dataresume = DB::table('resume_pasien')->first();
            foreach ($dataresume as $key => $value) {
                $dataresume->$key = "";
            }
            $dataresume->kd_dokter = $kd_dokter;
            $dataresume->nama = Auth::guard('pegawai')->user()->nama;

            if($kdpoli == 'U0003'){ //bedah
                $cekawalmedispoli = DB::table('penilaian_medis_ralan_bedah')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }elseif($kdpoli == 'U0004'){ //anak
                $cekawalmedispoli = DB::table('penilaian_medis_ralan_anak')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }elseif($kdpoli == 'U0005'){ //dalam
                $cekawalmedispoli = DB::table('penilaian_medis_ralan_penyakit_dalam')->select('*', 'gcs as kesadaran')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }elseif($kdpoli == 'U0006'){ //kandungan
                $cekawalmedispoli = DB::table('penilaian_medis_ralan_kandungan')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }elseif($kdpoli == 'U0007'){ //mata
                $cekawalmedispoli = DB::table('penilaian_medis_ralan_mata')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }elseif($kdpoli == 'U0008'){ //saraf
                $cekawalmedispoli = DB::table('penilaian_medis_ralan_neurologi')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }elseif($kdpoli == 'U0009'){ //paru
                $cekawalmedispoli = DB::table('penilaian_medis_ralan_paru')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }elseif($kdpoli == 'U0017'){ //jantung
                $cekawalmedispoli = DB::table('penilaian_medis_ralan_jantung')->select('*', 'keadaan_umum as kesadaran')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }elseif($kdpoli == '-'){ //igd
                $cekawalmedispoli = DB::table('penilaian_medis_igd')
                ->where('no_rawat', $request->no_rawat)->where('kd_dokter', $kd_dokter)->first();
            }

            if($cekawalmedispoli){
                // ambil data dari awal medis
                $dataresume->keluhan_utama = $cekawalmedispoli->keluhan_utama ?? '';
                if($cekawalmedispoli->kesadaran ?? null){
                    $dataresume->jalannya_penyakit =
                    "Riwayat penyakit: " . $cekawalmedispoli->rps ." , \r\nSuhu: " . $cekawalmedispoli->suhu." °C, Tensi: " . $cekawalmedispoli->td." mmHg, Nadi: " .
                        $cekawalmedispoli->nadi." x/mnt, Respirasi: " . $cekawalmedispoli->rr." /mnt, \r\nKesadaran: " .  $cekawalmedispoli->kesadaran;
                }else{
                    $dataresume->jalannya_penyakit =
                    "Riwayat penyakit: " . $cekawalmedispoli->rps ." , \r\nSuhu: " . $cekawalmedispoli->suhu." °C, Tensi: " . $cekawalmedispoli->td." mmHg, Nadi: " .
                        $cekawalmedispoli->nadi." x/mnt, Respirasi: " . $cekawalmedispoli->rr." /mnt";
                }


                if($cekawalmedispoli->diagnosis ?? ''){
                    $diagnosa = explode("\n", $cekawalmedispoli->diagnosis);
                    $dataresume->diagnosa_utama = $diagnosa[0] ?? "";
                    $dataresume->diagnosa_sekunder = $diagnosa[1] ?? "";
                    $dataresume->diagnosa_sekunder2 = $diagnosa[2] ?? "";
                    $dataresume->diagnosa_sekunder3 = $diagnosa[3] ?? "";
                    $dataresume->diagnosa_sekunder4 = $diagnosa[4] ?? "";
                }

            }else{
                // jika awal medis kosong, ambil di soap
                $cekawalmedispoli = DB::table('pemeriksaan_ralan')
                    ->where('no_rawat', $request->no_rawat)
                    ->where('nip', $kd_dokter)
                    ->orderby('jam_rawat', 'DESC')->first();

                if($cekawalmedispoli){
                    $dataresume->keluhan_utama = $cekawalmedispoli->keluhan;
                    $dataresume->jalannya_penyakit = "Pemeriksaan: " . $cekawalmedispoli->pemeriksaan .
                            "\r\nSuhu: " . $cekawalmedispoli->suhu_tubuh." °C, Tensi: " . $cekawalmedispoli->tensi." mmHg, Nadi: " .
                            $cekawalmedispoli->nadi." x/mnt, Respirasi: " . $cekawalmedispoli->respirasi." /mnt, spO2: " .
                            $cekawalmedispoli->spo2." x/mnt, GCS: " . $cekawalmedispoli->gcs." x/mnt, \r\nKesadaran: " .
                            $cekawalmedispoli->kesadaran;

                    if($cekawalmedispoli->penilaian ?? ''){
                        $diagnosa = explode("\n", $cekawalmedispoli->penilaian);
                        $dataresume->diagnosa_utama = $diagnosa[0] ?? "";
                        $dataresume->diagnosa_sekunder = $diagnosa[1] ?? "";
                        $dataresume->diagnosa_sekunder2 = $diagnosa[2] ?? "";
                        $dataresume->diagnosa_sekunder3 = $diagnosa[3] ?? "";
                        $dataresume->diagnosa_sekunder4 = $diagnosa[4] ?? "";
                    }
                }
            }
            // dd($cekawalmedispoli);
            $penunjanglab = DB::table('permintaan_lab as pl')->select('jpl.nm_perawatan')
                ->join('permintaan_pemeriksaan_lab as ppl', 'pl.noorder','=', 'ppl.noorder')
                ->join('jns_perawatan_lab as jpl', 'jpl.kd_jenis_prw','=', 'ppl.kd_jenis_prw')
                ->where('pl.no_rawat', $request->no_rawat)
                ->get();

            $penunjangrad = DB::table('permintaan_radiologi as pr')->select('jpr.nm_perawatan', 'jpr.kd_jenis_prw')
                ->join('permintaan_pemeriksaan_radiologi as ppr', 'pr.noorder','=', 'ppr.noorder')
                ->join('jns_perawatan_radiologi as jpr', 'jpr.kd_jenis_prw','=', 'ppr.kd_jenis_prw')
                ->where('pr.no_rawat', $request->no_rawat)
                ->get();

            // cek diagnosa pasien yang telah dimasukkan
            $cekdiagnosa = DB::table('diagnosa_pasien as dp')->select('dp.*', 'p.nm_penyakit')
                ->join('penyakit as p', 'p.kd_penyakit','=', 'dp.kd_penyakit')
                ->where('dp.no_rawat', $request->no_rawat)->where('dp.status', 'Ralan')->orderby('dp.prioritas', 'ASC')->get();

            // cek prosedur pasien yang telah dimasukkan
            $cekprosedur = DB::table('prosedur_pasien as pp')->select('pp.*', 'i.deskripsi_panjang')
                ->join('icd9 as i', 'i.kode','=', 'pp.kode')
                ->where('pp.no_rawat', $request->no_rawat)->where('pp.status', 'Ralan')->orderby('pp.prioritas', 'ASC')->get();

            $listpenunjanglab= "";
            if($penunjanglab->isNotEmpty()){
                $listpenunjanglab .= "Penunjang Laboratorium : ";
                foreach ($penunjanglab as $key => $value) {
                    $listpenunjanglab .= $value->nm_perawatan . ", ";
                }
            }

            $listpenunjangrad= "";
            if($penunjangrad->isNotEmpty()){
                // cek jika penunjang lab ada isi maka jalankan next line
                if($listpenunjanglab != null){
                    $listpenunjangrad .= "\r\n";
                }
                $listpenunjangrad .= "Penunjang Radiologi : ";
                foreach ($penunjangrad as $key => $value) {
                    $listpenunjangrad .= $value->kd_jenis_prw. " " .$value->nm_perawatan . ", ";
                }
            }
            $dataresume->pemeriksaan_penunjang = $listpenunjanglab . $listpenunjangrad;

            // cek jika awalmedis bedah terisi maka keluhan utama ditampilkan dari awal medis bedah
            // if($cekawalmedisbedah){
            //     $dataresume->keluhan_utama = $cekawalmedisbedah->keluhan_utama ?? '';
            //     $dataresume->jalannya_penyakit =
            //     "Pemeriksaan: " . $cekawalmedisbedah->rps ." , ". $cekawalmedisbedah->ket_lokalis .
            //             "\r\nSuhu: " . $cekawalmedisbedah->suhu." °C, Tensi: " . $cekawalmedisbedah->td." mmHg, Nadi: " .
            //             $cekawalmedisbedah->nadi." x/mnt, Respirasi: " . $cekawalmedisbedah->rr." /mnt, GCS: " .
            //             $cekawalmedisbedah->gcs." x/mnt, \r\nKesadaran: " .  $cekawalmedisbedah->kesadaran;
            // }
            // elseif($cekawalmedisdalam){
            //     $dataresume->keluhan_utama = $cekawalmedisdalam->keluhan_utama ?? '';
            //     $dataresume->jalannya_penyakit = $cekawalmedisdalam->rps ."\n". $cekawalmedisdalam->lainnya ?? '';
            // }
            // elseif($keluhanutama){
            //     $dataresume->keluhan_utama = $keluhanutama->keluhan;
            //     $dataresume->jalannya_penyakit = "Pemeriksaan: " . $keluhanutama->pemeriksaan .
            //             "\r\nSuhu: " . $keluhanutama->suhu_tubuh." °C, Tensi: " . $keluhanutama->tensi." mmHg, Nadi: " .
            //             $keluhanutama->nadi." x/mnt, Respirasi: " . $keluhanutama->respirasi." /mnt, spO2: " .
            //             $keluhanutama->spo2." x/mnt, GCS: " . $keluhanutama->gcs." x/mnt, \r\nKesadaran: " .
            //             $keluhanutama->kesadaran;
            // }
            // else{
            //     $dataresume->keluhan_utama = '';
            //     $dataresume->jalannya_penyakit = '';
            // }

            // cek diagnosa
            if($cekdiagnosa->isNotEmpty()){
                if (isset($cekdiagnosa[0])) {
                    $dataresume->diagnosa_utama = $cekdiagnosa[0]->nm_penyakit;
                    $dataresume->kd_diagnosa_utama = $cekdiagnosa[0]->kd_penyakit;
                }
                if (isset($cekdiagnosa[1])) {
                    $dataresume->diagnosa_sekunder = $cekdiagnosa[1]->nm_penyakit;
                    $dataresume->kd_diagnosa_sekunder = $cekdiagnosa[1]->kd_penyakit;
                }
                if (isset($cekdiagnosa[2])) {
                    $dataresume->diagnosa_sekunder2 = $cekdiagnosa[2]->nm_penyakit;
                    $dataresume->kd_diagnosa_sekunder2 = $cekdiagnosa[2]->kd_penyakit;
                }
            }else{
                // if($cekawalmedisbedah->diagnosis ?? ''){
                //     $diagnosa = explode("\n", $cekawalmedisbedah->diagnosis);
                //     $dataresume->diagnosa_utama = $diagnosa[0] ?? "";
                //     $dataresume->diagnosa_sekunder = $diagnosa[1] ?? "";
                //     $dataresume->diagnosa_sekunder2 = $diagnosa[2] ?? "";
                //     $dataresume->diagnosa_sekunder3 = $diagnosa[3] ?? "";
                //     $dataresume->diagnosa_sekunder4 = $diagnosa[4] ?? "";

                //     $dataresume->prosedur_utama = $cekawalmedisbedah->tindakan;
                // }
                // if($cekawalmedisdalam->diagnosis ?? ''){
                //     $diagnosa = explode("\n", $cekawalmedisdalam->diagnosis);
                //     $dataresume->diagnosa_utama = $diagnosa[0] ?? "";
                //     $dataresume->diagnosa_sekunder = $diagnosa[1] ?? "";
                //     $dataresume->diagnosa_sekunder2 = $diagnosa[2] ?? "";
                //     $dataresume->diagnosa_sekunder3 = $diagnosa[3] ?? "";
                //     $dataresume->diagnosa_sekunder4 = $diagnosa[4] ?? "";

                //     $dataresume->prosedur_utama = $cekawalmedisdalam->tindakan;
                // }
                // elseif($keluhanutama->penilaian ?? ''){
                //     $diagnosa = explode("\n", $keluhanutama->penilaian);
                //     $dataresume->diagnosa_utama = $diagnosa[0] ?? "";
                //     $dataresume->diagnosa_sekunder = $diagnosa[1] ?? "";
                //     $dataresume->diagnosa_sekunder2 = $diagnosa[2] ?? "";
                //     $dataresume->diagnosa_sekunder3 = $diagnosa[3] ?? "";
                //     $dataresume->diagnosa_sekunder4 = $diagnosa[4] ?? "";
                // }
            }

            // cek prosedur
            if($cekprosedur->isNotEmpty()){
                if (isset($cekprosedur[0])) {
                    $dataresume->prosedur_utama = $cekprosedur[0]->deskripsi_panjang;
                    $dataresume->kd_prosedur_utama = $cekprosedur[0]->kode;
                }
            }
        }

        //  dd($dataresume);
         return view('form/resume', [
             'detailpasien' => $detailpasien,
             'dataresume' => $dataresume,
             'no_rawat' => $no_rawat,
             'cekriwayatresume' => $cekriwayatresume
         ]);
    }

    public function ekg(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');
        $cekriwayatekg = 0;

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('hasil_pemeriksaan_ekg')->where('no_rawat', '=', $no_rawat)->exists()) {
            $cekriwayatekg = 1;
            $pem_ekg = DB::table('hasil_pemeriksaan_ekg')->select('hasil_pemeriksaan_ekg.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'hasil_pemeriksaan_ekg.kd_dokter')->first();
        }else{
            $pem_ekg = DB::table('hasil_pemeriksaan_ekg')->first();
            foreach ($pem_ekg as $key => $value) {
                $pem_ekg->$key = "";
            }
            $pem_ekg->kd_dokter = $kd_dokter;
            $pem_ekg->nama = Auth::guard('pegawai')->user()->nama;
        }
        return view('form/pemeriksaanekg', [
            'detailpasien' => $detailpasien,
            'pem_ekg' => $pem_ekg,
            'cekriwayatekg' => $cekriwayatekg,
            'no_rawat' => $no_rawat
        ]);
    }

    public function usg(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');
        $cekriwayatusg = 0;

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('hasil_pemeriksaan_usg')->where('no_rawat', '=', $no_rawat)->exists()) {
            $cekriwayatusg = 1;
            $pem_usg = DB::table('hasil_pemeriksaan_usg')->select('hasil_pemeriksaan_usg.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'hasil_pemeriksaan_usg.kd_dokter')->first();
        }else{
            $pem_usg = DB::table('hasil_pemeriksaan_usg')->first();
            foreach ($pem_usg as $key => $value) {
                $pem_usg->$key = "";
            }
            $pem_usg->kd_dokter = $kd_dokter;
            $pem_usg->nama = Auth::guard('pegawai')->user()->nama;
        }
        return view('form/pemeriksaanusg', [
            'detailpasien' => $detailpasien,
            'pem_usg' => $pem_usg,
            'cekriwayatusg' => $cekriwayatusg,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjresumegabung(Request $request){
        // dd($request->all());
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        $cekriwayatresume = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
           ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
           ->join('resume_pasien as c', 'a.no_rawat','=', 'c.no_rawat')
           ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
           ->where('a.no_rawat', $request->no_rawat)->count();

        if($cekriwayatresume == 1){
            // dd("satu");
            $dataresume = DB::table('resume_pasien')->select('resume_pasien.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'resume_pasien.kd_dokter')->first();

            $keluhanutama = DB::table('pemeriksaan_ralan')->select('keluhan', 'pemeriksaan', 'penilaian')
                ->where('no_rawat', $request->no_rawat)
                ->where('nip', $kd_dokter)
                ->orderby('jam_rawat', 'DESC')->first();

            if($keluhanutama == ''){
                $request->session()->flash('error', "Dokter pengirim belum mengisi resume");
                return redirect()->back();
            }

            $penunjanglab = DB::table('permintaan_lab as pl')->select('jpl.nm_perawatan')
                ->join('permintaan_pemeriksaan_lab as ppl', 'pl.noorder','=', 'ppl.noorder')
                ->join('jns_perawatan_lab as jpl', 'jpl.kd_jenis_prw','=', 'ppl.kd_jenis_prw')
                ->where('pl.no_rawat', $request->no_rawat)
                ->get();

            $penunjangrad = DB::table('permintaan_radiologi as pr')->select('jpr.nm_perawatan')
                ->join('permintaan_pemeriksaan_radiologi as ppr', 'pr.noorder','=', 'ppr.noorder')
                ->join('jns_perawatan_radiologi as jpr', 'jpr.kd_jenis_prw','=', 'ppr.kd_jenis_prw')
                ->where('pr.no_rawat', $request->no_rawat)
                ->get();

            $listpenunjanglab= "";
            if($penunjanglab->isNotEmpty()){
                $listpenunjanglab .= "Penunjang Laboratorium : ";
                foreach ($penunjanglab as $key => $value) {
                    $listpenunjanglab .= $value->nm_perawatan . ", ";
                }
            }

            $listpenunjangrad= "";
            if($penunjangrad->isNotEmpty()){
                // cek jika penunjang lab ada isi maka jalankan next line
                if($listpenunjanglab != null){
                    $listpenunjangrad .= "\r\n";
                }
                $listpenunjangrad .= "Penunjang Radiologi : ";
                foreach ($penunjangrad as $key => $value) {
                    $listpenunjangrad .= $value->nm_perawatan . ", ";
                }
            }
            $dataresume->pemeriksaan_penunjang = $listpenunjanglab . $listpenunjangrad;

            $diagnosa = explode("\n", $keluhanutama->penilaian ?? '');
            // cek apakah diagnosa sebelumnya sudah terisi
            if ($dataresume->diagnosa_sekunder == '-') {
                $dataresume->diagnosa_sekunder = $diagnosa[0] ?? "";
                $dataresume->diagnosa_sekunder2 = $diagnosa[1] ?? "";
            }else if ($dataresume->diagnosa_sekunder2 == '-'){
                $dataresume->diagnosa_sekunder2 = $diagnosa[0] ?? "";
                $dataresume->diagnosa_sekunder3 = $diagnosa[1] ?? "";
            }else if ($dataresume->diagnosa_sekunder3 == '-'){
                $dataresume->diagnosa_sekunder3 = $diagnosa[0] ?? "";
                $dataresume->diagnosa_sekunder4 = $diagnosa[1] ?? "";
            }else if ($dataresume->diagnosa_sekunder4 == '-'){
                $dataresume->diagnosa_sekunder4 = $diagnosa[0] ?? "";
            }

            // dd($keluhanutama, $dataresume);
        }else{
            $request->session()->flash('error', "Dokter belum mengisi data SOAP pasien");
            return redirect()->back();
        }

        return view('form/resumegabung', [
            'detailpasien' => $detailpasien,
            'keluhanutama' => $keluhanutama,
            'dataresume' => $dataresume,
            'no_rawat' => $no_rawat,
            'cekriwayatresume' => $cekriwayatresume
        ]);
   }

    public function permintaanlab(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        $jnsperawatanlab = DB::table('jns_perawatan_lab as a')->select('a.kd_jenis_prw', 'a.nm_perawatan', 'b.Pemeriksaan', 'b.id_template')->leftjoin('template_laboratorium as b', 'b.kd_jenis_prw', '=', 'a.kd_jenis_prw')->where('status', '1')->get();

        return view('form/permintaanlab', [
            'detailpasien' => $detailpasien,
            'jnsperawatanlab' => $jnsperawatanlab,
            'no_rawat' => $no_rawat
        ]);
    }

    public function permintaanrad(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        $jnsperawatanrad = DB::table('jns_perawatan_radiologi as a')->select('a.kd_jenis_prw', 'a.nm_perawatan')->where('status', '1')->get();

        return view('form/permintaanrad', [
            'detailpasien' => $detailpasien,
            'jnsperawatanrad' => $jnsperawatanrad,
            'no_rawat' => $no_rawat
        ]);
    }

    public function rjresep(Request $request){
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        $resepdokter = DB::table('databarang as db')->select('db.kode_brng', 'db.nama_brng', 'db.ralan', 'db.letak_barang','jenis.nama', 'db.kode_sat', 'gudangbarang.stok')
            ->join('jenis', 'jenis.kdjns','=', 'db.kdjns')
            ->join('gudangbarang', 'gudangbarang.kode_brng','=', 'db.kode_brng')
            ->where('db.status', '=', '1')->where('gudangbarang.stok', '>', '0')
            ->groupby('gudangbarang.kode_brng')->orderby('db.nama_brng')->get();

        $listresep = DB::table('resep_obat as ro')
            ->select('ro.kd_dokter', 'p.nama', 'ro.no_rawat', 'rd.*', 'db.nama_brng')
            ->leftjoin('pegawai as p', 'p.nik', '=', 'ro.kd_dokter')
            ->join('resep_dokter as rd', 'rd.no_resep', '=', 'ro.no_resep')
            ->join('databarang as db', 'db.kode_brng', '=', 'rd.kode_brng')
            ->where('no_rawat', $no_rawat)->orderby('rd.no_resep', 'DESC')->get();

        // dd($listresep);

            // dd($resepdokter);
        // select databarang.kode_brng, databarang.nama_brng, databarang.letak_barang,jenis.nama, databarang.kode_sat, sum(gudangbarang.stok) as stok
        //               from databarang
		// 									inner join jenis on databarang.kdjns=jenis.kdjns
		// 									inner join gudangbarang on databarang.kode_brng=gudangbarang.kode_brng
        //               where databarang.status='1' and gudangbarang.stok>0 group by gudangbarang.kode_brng order by databarang.nama_brng


        return view('form/resepdokter', [
            'detailpasien' => $detailpasien,
            'resepdokter' => $resepdokter,
            'listresep' => $listresep,
            'no_rawat' => $no_rawat
        ]);
    }

    public function create(Request $request)
    {
        // dd($request->all());
        if($request->niplama != $request->nip && $request->action == 'update'){
            if($request->tabel != 'DataResumeMedisPasienRawatJalan' && $request->tabel != 'DataResumeMedisPasienRawatJalanInternal'){
                $request->session()->flash('error', "Data Tidak Dapat Disimpan, Dokter Penangung Jawab Tidak Sama");
                return redirect()->back();
            }
        }elseif($request->niplama != $request->nip && $request->action == 'update_with_time'){
            $request->session()->flash('error', "Data Tidak Dapat Disimpan, Dokter Penangung Jawab Tidak Sama");
            return redirect()->back();
        }elseif($request->action == 'hapus'){
            return $this->delete($request);
        }

        foreach ($request->all() as $i => $value) {
            // unset($request[$i]);
            if(!$request->filled($i)){
                $request->merge([$i => '-']);
            }
        }

        if($request->tabel == 'DataResumeMedisPasienRawatJalan'){
            $DataResumeMedisPasienRawatJalan = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'keluhan_utama' => $request->keluhan_utama,
                'jalannya_penyakit' => $request->jalannya_penyakit,
                'pemeriksaan_penunjang' => $request->pemeriksaan_penunjang,
                'hasil_laborat' => $request->hasil_laborat,
                'diagnosa_utama' => $request->diagnosa_utama,
                'kd_diagnosa_utama' => $request->kd_diagnosa_utama,
                'diagnosa_sekunder' => $request->diagnosa_sekunder,
                'kd_diagnosa_sekunder' => $request->kd_diagnosa_sekunder,
                'diagnosa_sekunder2' => $request->diagnosa_sekunder2,
                'kd_diagnosa_sekunder2' => $request->kd_diagnosa_sekunder2,
                'diagnosa_sekunder3' => $request->diagnosa_sekunder3,
                'kd_diagnosa_sekunder3' => $request->kd_diagnosa_sekunder3,
                'diagnosa_sekunder4' => $request->diagnosa_sekunder4,
                'kd_diagnosa_sekunder4' => $request->kd_diagnosa_sekunder4,
                'prosedur_utama' => $request->prosedur_utama,
                'kd_prosedur_utama' => $request->kd_prosedur_utama,
                'prosedur_sekunder' => $request->prosedur_sekunder,
                'kd_prosedur_sekunder' => $request->kd_prosedur_sekunder,
                'prosedur_sekunder2' => $request->prosedur_sekunder2,
                'kd_prosedur_sekunder2' => $request->kd_prosedur_sekunder2,
                'prosedur_sekunder3' => $request->prosedur_sekunder3,
                'kd_prosedur_sekunder3' => $request->kd_prosedur_sekunder3,
                'obat_pulang' => $request->obat_pulang
            ];
            return $this->func_create($request, $DataResumeMedisPasienRawatJalan, 'resume_pasien', 'form/resume');
        }
        elseif($request->tabel == 'DataResumeMedisPasienRawatJalanInternal'){
            $DataResumeMedisPasienRawatJalan = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->niplama,
                'keluhan_utama' => $request->keluhan_utama ."\r\n". $request->keluhan_utama2,
                'jalannya_penyakit' => $request->jalannya_penyakit ."\r\n". $request->jalannya_penyakit2,
                'pemeriksaan_penunjang' => $request->pemeriksaan_penunjang,
                'hasil_laborat' => $request->hasil_laborat,
                'diagnosa_utama' => $request->diagnosa_utama,
                'kd_diagnosa_utama' => $request->kd_diagnosa_utama,
                'diagnosa_sekunder' => $request->diagnosa_sekunder,
                'kd_diagnosa_sekunder' => $request->kd_diagnosa_sekunder,
                'diagnosa_sekunder2' => $request->diagnosa_sekunder2,
                'kd_diagnosa_sekunder2' => $request->kd_diagnosa_sekunder2,
                'diagnosa_sekunder3' => $request->diagnosa_sekunder3,
                'kd_diagnosa_sekunder3' => $request->kd_diagnosa_sekunder3,
                'diagnosa_sekunder4' => $request->diagnosa_sekunder4,
                'kd_diagnosa_sekunder4' => $request->kd_diagnosa_sekunder4,
                'prosedur_utama' => $request->prosedur_utama,
                'kd_prosedur_utama' => $request->kd_prosedur_utama,
                'prosedur_sekunder' => $request->prosedur_sekunder,
                'kd_prosedur_sekunder' => $request->kd_prosedur_sekunder,
                'prosedur_sekunder2' => $request->prosedur_sekunder2,
                'kd_prosedur_sekunder2' => $request->kd_prosedur_sekunder2,
                'prosedur_sekunder3' => $request->prosedur_sekunder3,
                'kd_prosedur_sekunder3' => $request->kd_prosedur_sekunder3,
                'obat_pulang' => $request->obat_pulang
            ];
            return $this->func_create($request, $DataResumeMedisPasienRawatJalan, 'resume_pasien', 'form/resume');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanParu') {
            $permintaan = $this->permintan($request);
            $request->terapi = $permintaan['terapi'];
            $request->lab = $permintaan['lab'];
            $request->rad = $permintaan['rad'];
            // dd($request->all());
            $PenilaianAwalMedisRawatJalanParu = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis' => $request->anamnesis,
                'hubungan' => $request->hubungan,
                'keluhan_utama' => $request->keluhan_utama,
                'rpo' => $request->rpo,
                'rps' => $request->rps,
                'rpd' => $request->rpd,
                'alergi' => $request->alergi,
                'kesadaran' => $request->kesadaran,
                'td' => $request->td,
                'nadi' => $request->nadi,
                'suhu' => $request->suhu,
                'rr' => $request->rr,
                'status' => $request->status,
                'bb' => $request->bb,
                'nyeri' => $request->nyeri,
                'gcs' => $request->gcs,
                'kepala' => $request->kepala,
                'thoraks' => $request->thoraks,
                'abdomen' => $request->abdomen,
                'muskulos' => $request->muskulos,
                'lainnya' => $request->lainnya,
                'ket_lokalis' => $request->ket_lokalis,
                'lab' => $request->lab,
                'rad' => $request->rad,
                'pemeriksaan' => $request->pemeriksaan,
                'diagnosis' => $request->diagnosis,
                'diagnosis2' => $request->diagnosis2,
                'permasalahan' => $request->permasalahan,
                'terapi' => $request->terapi,
                'tindakan' => $request->tindakan,
                'edukasi' => $request->edukasi
            ];
            $this->simpanawalmediskesoap($request);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanParu, 'penilaian_medis_ralan_paru', 'form/awalmedisparu');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanBedah') {
            $permintaan = $this->permintan($request);
            $request->terapi = $permintaan['terapi'];
            $request->lab = $permintaan['lab'];
            $request->rad = $permintaan['rad'];

            $PenilaianAwalMedisRawatJalanBedah = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis' => $request->anamnesis,
                'hubungan' => $request->hubungan,
                'keluhan_utama' => $request->keluhan_utama,
                'rpo' => $request->rpo,
                'rps' => $request->rps,
                'rpd' => $request->rpd,
                'alergi' => $request->alergi,
                'kesadaran' => $request->kesadaran,
                'td' => $request->td,
                'nadi' => $request->nadi,
                'suhu' => $request->suhu,
                'rr' => $request->rr,
                'status' => $request->status,
                'bb' => $request->bb,
                'nyeri' => $request->nyeri,
                'gcs' => $request->gcs,
                'kepala' => $request->kepala,
                'thoraks' => $request->thoraks,
                'abdomen' => $request->abdomen,
                'ekstremitas' => $request->ekstremitas,
                'genetalia' => $request->genetalia,
                'columna' => $request->columna,
                'muskulos' => $request->muskulos,
                'lainnya' => $request->lainnya,
                'ket_lokalis' => $request->ket_lokalis,
                'lab' => $request->lab,
                'rad' => $request->rad,
                'pemeriksaan' => $request->pemeriksaan,
                'diagnosis' => $request->diagnosis,
                'diagnosis2' => $request->diagnosis2,
                'permasalahan' => $request->permasalahan,
                'terapi' => $request->terapi,
                'tindakan' => $request->tindakan,
                'edukasi' => $request->edukasi
            ];
            $this->simpanawalmediskesoap($request);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanBedah, 'penilaian_medis_ralan_bedah', 'form/awalmedisbedah');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanSyaraf') {
            $permintaan = $this->permintan($request);
            $request->terapi = $permintaan['terapi'];
            $request->lab = $permintaan['lab'];
            $request->rad = $permintaan['rad'];

            $PenilaianAwalMedisRawatJalanSyaraf = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis'=> $request->anamnesis,
                'hubungan' => $request->hubungan,
                'keluhan_utama' => $request->keluhan_utama,
                'rpo' => $request->rpo,
                'rps' => $request->rps,
                'rpd' => $request->rpd,
                'alergi' => $request->alergi,
                'kesadaran' => $request->kesadaran,
                'status' => $request->status,
                'td' => $request->td,
                'nadi' => $request->nadi,
                'suhu' => $request->suhu,
                'rr' => $request->rr,
                'bb' => $request->bb,
                'nyeri' => $request->nyeri,
                'gcs' => $request->gcs,
                'kepala' => $request->kepala,
                'keterangan_kepala' => $request->keterangan_kepala,
                'thoraks' => $request->thoraks,
                'keterangan_thoraks' => $request->keterangan_thoraks,
                'abdomen' => $request->abdomen,
                'keterangan_abdomen' => $request->keterangan_abdomen,
                'ekstremitas' => $request->ekstremitas,
                'keterangan_ekstremitas' => $request->keterangan_ekstremitas,
                'columna' => $request->columna,
                'keterangan_columna' => $request->keterangan_columna,
                'muskulos' => $request->muskulos,
                'keterangan_muskulos' => $request->keterangan_muskulos,
                'lainnya' => $request->lainnya,
                'lab' => $request->lab,
                'rad' => $request->rad,
                'penunjanglain' => $request->penunjanglain,
                'diagnosis' => $request->diagnosis,
                'diagnosis2' => $request->diagnosis2,
                'permasalahan' => $request->permasalahan,
                'terapi' => $request->terapi,
                'tindakan' => $request->tindakan,
                'edukasi' => $request->edukasi
            ];
            // dd($request->all(), $PenilaianAwalMedisRawatJalanSyaraf);
            $this->simpanawalmediskesoap($request);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanSyaraf, 'penilaian_medis_ralan_neurologi', 'form/awalmedissyaraf');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanObsgyn') {
            $permintaan = $this->permintan($request);
            $request->tata = $permintaan['terapi'] . ", ";
            $request->penunjang = $permintaan['lab'];

            $PenilaianAwalMedisRawatJalanObsgyn = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis'=> $request->anamnesis,
                'hubungan'=> $request->hubungan,
                'keluhan_utama'=> $request->keluhan_utama,
                'rps'=> $request->rps,
                'rpd'=> $request->rpd,
                'rpk'=> $request->rpk,
                'rpo'=> $request->rpo,
                'alergi'=> $request->alergi,
                'keadaan'=> $request->keadaan,
                'gcs'=> $request->gcs,
                'kesadaran'=> $request->kesadaran,
                'td'=> $request->td,
                'nadi'=> $request->nadi,
                'rr'=> $request->rr,
                'suhu'=> $request->suhu,
                'spo'=> $request->spo,
                'bb'=> $request->bb,
                'tb'=> $request->tb,
                'kepala'=> $request->kepala,
                'mata'=> $request->mata,
                'gigi'=> $request->gigi,
                'tht'=> $request->tht,
                'thoraks'=> $request->thoraks,
                'abdomen'=> $request->abdomen,
                'genital'=> $request->genital,
                'ekstremitas'=> $request->ekstremitas,
                'kulit'=> $request->kulit,
                'ket_fisik'=> $request->ket_fisik,
                'tfu'=> $request->tfu,
                'tbj'=> $request->tbj,
                'his'=> $request->his,
                'kontraksi'=> $request->kontraksi,
                'kulit'=> $request->kulit,
                'djj'=> $request->djj,
                'inspeksi'=> $request->inspeksi,
                'inspekulo'=> $request->inspekulo,
                'vt'=> $request->vt,
                'rt'=> $request->rt,
                'ultra'=> $request->ultra,
                'kardio'=> $request->kardio,
                'lab'=> $request->lab,
                'diagnosis'=> $request->diagnosis,
                'tata'=> $request->tata,
                'konsul'=> $request->konsul
            ];
            $this->simpanawalmediskesoap($request);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanObsgyn, 'penilaian_medis_ralan_kandungan', 'form/awalmedisobsgyn');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanAnak') {
            $permintaan = $this->permintan($request);
            $request->tata = $permintaan['terapi'] . ", ";
            $request->penunjang = $permintaan['lab'] . ", ". $permintaan['rad'];

            $PenilaianAwalMedisRawatJalanAnak = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis'=> $request->anamnesis,
                'hubungan'=> $request->hubungan,
                'keluhan_utama'=> $request->keluhan_utama,
                'rps'=> $request->rps,
                'rpd'=> $request->rpd,
                'rpk'=> $request->rpk,
                'rpo'=> $request->rpo,
                'alergi'=> $request->alergi,
                'keadaan'=> $request->keadaan,
                'gcs'=> $request->gcs,
                'kesadaran'=> $request->kesadaran,
                'td'=> $request->td,
                'nadi'=> $request->nadi,
                'rr'=> $request->rr,
                'suhu'=> $request->suhu,
                'spo'=> $request->spo,
                'bb'=> $request->bb,
                'tb'=> $request->tb,
                'kepala'=> $request->kepala,
                'mata'=> $request->mata,
                'gigi'=> $request->gigi,
                'tht'=> $request->tht,
                'thoraks'=> $request->thoraks,
                'abdomen'=> $request->abdomen,
                'genital'=> $request->genital,
                'ekstremitas'=> $request->ekstremitas,
                'kulit'=> $request->kulit,
                'ket_fisik'=> $request->ket_fisik,
                'ket_lokalis'=> $request->ket_lokalis,
                'penunjang'=> $request->penunjang,
                'diagnosis'=> $request->diagnosis,
                'tata'=> $request->tata,
                'konsul'=> $request->konsul
            ];
            $this->simpanawalmediskesoap($request);
            // dd($request->all(), $PenilaianAwalMedisRawatJalanAnak);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanAnak, 'penilaian_medis_ralan_anak', 'form/awalmedisanak');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanMata') {
            $permintaan = $this->permintan($request);
            $request->terapi = $permintaan['terapi'];
            $request->lab = $permintaan['lab'];
            $request->rad = $permintaan['rad'];

            $PenilaianAwalMedisRawatJalanMata = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis'=> $request->anamnesis,
                'hubungan'=> $request->hubungan,
                'keluhan_utama'=> $request->keluhan_utama,
                'rps'=> $request->rps,
                'rpd'=> $request->rpd,
                'rpo'=> $request->rpo,
                'alergi' => $request->alergi,
                'td' => $request->td,
                'bb' => $request->bb,
                'suhu' => $request->suhu,
                'nadi' => $request->nadi,
                'rr' => $request->rr,
                'nyeri' => $request->nyeri,
                'status' => $request->status,
                'visuskanan' => $request->visuskanan,
                'visuskiri' => $request->visuskiri,
                'cckanan' => $request->cckanan,
                'cckiri' => $request->cckiri,
                'palkanan' => $request->palkanan,
                'palkiri' => $request->palkiri,
                'conkanan' => $request->conkanan,
                'conkiri' => $request->conkiri,
                'corneakanan' => $request->corneakanan,
                'corneakiri' => $request->corneakiri,
                'coakanan' => $request->coakanan,
                'coakiri' => $request->coakiri,
                'pupilkanan' => $request->pupilkanan,
                'pupilkiri' => $request->pupilkiri,
                'lensakanan' => $request->lensakanan,
                'lensakiri' => $request->lensakiri,
                'funduskanan' => $request->funduskanan,
                'funduskiri' => $request->funduskiri,
                'papilkanan' => $request->papilkanan,
                'papilkiri' => $request->papilkiri,
                'retinakanan' => $request->retinakanan,
                'retinakiri' => $request->retinakiri,
                'makulakanan' => $request->makulakanan,
                'makulakiri' => $request->makulakiri,
                'tiokanan' => $request->tiokanan,
                'tiokiri' => $request->tiokiri,
                'mbokanan' => $request->mbokanan,
                'mbokiri' => $request->mbokiri,
                'lab' => $request->lab,
                'rad' => $request->rad,
                'penunjang' => $request->penunjang,
                'tes' => $request->tes,
                'pemeriksaan' => $request->pemeriksaan,
                'diagnosis' => $request->diagnosis,
                'diagnosisbdg' => $request->diagnosisbdg,
                'permasalahan' => $request->permasalahan,
                'terapi' => $request->terapi,
                'tindakan' => $request->tindakan,
                'edukasi' => $request->edukasi
            ];
            // dd($request->all(), $PenilaianAwalMedisRawatJalanMata);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanMata, 'penilaian_medis_ralan_mata', 'form/awalmedismata');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanDalam') {
            // dd($request->all());
            $permintaan = $this->permintan($request);
            $request->terapi = $permintaan['terapi'];
            $request->lab = $permintaan['lab'];
            $request->rad = $permintaan['rad'];

            $PenilaianAwalMedisRawatJalanDalam = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis'=> $request->anamnesis,
                'hubungan' => $request->hubungan,
                'keluhan_utama' => $request->keluhan_utama,
                'rpo' => $request->rpo,
                'rps' => $request->rps,
                'rpd' => $request->rpd,
                'alergi' => $request->alergi,
                'status' => $request->status,
                'td' => $request->td,
                'nadi' => $request->nadi,
                'suhu' => $request->suhu,
                'rr' => $request->rr,
                'bb' => $request->bb,
                'nyeri' => $request->nyeri,
                'gcs' => $request->gcs,
                'kondisi' => $request->kondisi,
                'kepala' => $request->kepala,
                'keterangan_kepala' => $request->keterangan_kepala,
                'thoraks' => $request->thoraks,
                'keterangan_thorak' => $request->keterangan_thorak,
                'abdomen' => $request->abdomen,
                'keterangan_abdomen' => $request->keterangan_abdomen,
                'ekstremitas' => $request->ekstremitas,
                'keterangan_ekstremitas' => $request->keterangan_ekstremitas,
                'lainnya' => $request->lainnya,
                'lab' => $request->lab,
                'rad' => $request->rad,
                'penunjanglain' => $request->penunjanglain,
                'diagnosis' => $request->diagnosis,
                'diagnosis2' => $request->diagnosis2,
                'permasalahan' => $request->permasalahan,
                'terapi' => $request->terapi,
                'tindakan' => $request->tindakan,
                'edukasi' => $request->edukasi
            ];
            // dd(9);
            $this->simpanawalmediskesoap($request);
            // dd($request->all(), $PenilaianAwalMedisRawatJalanDalam);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanDalam, 'penilaian_medis_ralan_penyakit_dalam', 'form/awalmedisdalam');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanUmum') {
            $permintaan = $this->permintan($request);
            $request->tata = $request->tata . $permintaan['terapi'] ;
            // dd($permintaan['lab']);
            if($permintaan['lab'] == null || $permintaan['rad'] == null){
                $request->penunjang = '-';
            }else{
                $request->penunjang = $permintaan['lab'] . $permintaan['rad'];
            }

            $PenilaianAwalMedisRawatJalanUmum = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis'=> $request->anamnesis,
                'hubungan'=> $request->hubungan,
                'keluhan_utama'=> $request->keluhan_utama,
                'rps'=> $request->rps,
                'rpd'=> $request->rpd,
                'rpk'=> $request->rpk,
                'rpo'=> $request->rpo,
                'alergi'=> $request->alergi,
                'keadaan'=> $request->keadaan,
                'gcs'=> $request->gcs,
                'kesadaran'=> $request->kesadaran,
                'td'=> $request->td,
                'nadi'=> $request->nadi,
                'rr'=> $request->rr,
                'suhu'=> $request->suhu,
                'spo'=> $request->spo,
                'bb'=> $request->bb,
                'tb'=> $request->tb,
                'kepala'=> $request->kepala,
                'gigi'=> $request->gigi,
                'mata'=> $request->mata,
                'leher'=> $request->leher,
                'thoraks'=> $request->thoraks,
                'abdomen'=> $request->abdomen,
                'genital'=> $request->genital,
                'ekstremitas'=> $request->ekstremitas,
                'ket_fisik'=> $request->ket_fisik,
                'ekg'=> $request->ekg,
                'rad'=> $request->rad,
                'lab'=> $request->lab,
                'ket_lokalis'=> $request->ket_lokalis,
                'diagnosis'=> $request->diagnosis,
                'tata'=> $request->tata ?? '-',
            ];
            // dd($request->all(), $PenilaianAwalMedisRawatJalanUmum);
            $this->simpanawalmediskesoap($request);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanUmum, 'penilaian_medis_igd', 'form/awalmedisumum');
        }
        elseif ($request->tabel == 'PenilaianAwalMedisRawatJalanJantung') {
            // dd($request->all());
            $permintaan = $this->permintan($request);
            $request->terapi = $permintaan['terapi'];
            $request->lab = $permintaan['lab'];
            $request->rad = $permintaan['rad'];

            $PenilaianAwalMedisRawatJalanJantung = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'anamnesis' => $request->anamnesis,
                'hubungan' => $request->hubungan,
                'keluhan_utama' => $request->keluhan_utama,
                'rps' => $request->rps,
                'rpk' => $request->rpk,
                'rpd' => $request->rpd,
                'rpo' => $request->rpo,
                'alergi' => $request->alergi,
                'td' => $request->td,
                'bb' => $request->bb,
                'tb' => $request->tb,
                'suhu' => $request->suhu,
                'nadi' => $request->nadi,
                'rr' => $request->rr,
                'keadaan_umum' => $request->keadaan_umum,
                'nyeri' => $request->nyeri,
                'status_nutrisi' => $request->status_nutrisi,
                'jantung' => $request->jantung,
                'keterangan_jantung' => $request->keterangan_jantung,
                'paru' => $request->paru,
                'keterangan_paru' => $request->keterangan_paru,
                'ekstrimitas' => $request->ekstrimitas,
                'keterangan_ekstrimitas' => $request->keterangan_ekstrimitas,
                'lainnya' => $request->lainnya,
                'lab' => $request->lab,
                'ekg' => $request->ekg,
                'penunjang_lain' => $request->penunjang_lain,
                'diagnosis' => $request->diagnosis,
                'diagnosis2' => $request->diagnosis2,
                'permasalahan' => $request->permasalahan,
                'terapi' => $request->terapi,
                'tindakan' => $request->tindakan,
                'edukasi' => $request->edukasi
            ];
            $this->simpanawalmediskesoap($request);
            return $this->func_create($request, $PenilaianAwalMedisRawatJalanJantung, 'penilaian_medis_ralan_jantung', 'form/awalmedisjantung');
        }
        elseif ($request->tabel == 'HasilPemeriksaanEKG') {
            $HasilPemeriksaanEKG = [
                'no_rawat' => $request->no_rawat,
                'tanggal' => $request->tanggal,
                'kd_dokter' => $request->nip,
                'diagnosa_klinis' => $request->diagnosa_klinis,
                'kiriman_dari' => $request->kiriman_dari,
                'irama' => $request->irama,
                'laju_jantung' => $request->laju_jantung,
                'gelombangp' => $request->gelombangp,
                'intervalpr' => $request->intervalpr,
                'axis' => $request->axis,
                'kompleksqrs' => $request->kompleksqrs,
                'segmenst' => $request->segmenst,
                'gelombangt' => $request->gelombangt,
                'kesimpulan' => $request->kesimpulan
            ];
            return $this->func_create($request, $HasilPemeriksaanEKG, 'hasil_pemeriksaan_ekg', 'ekg');
        }
        elseif ($request->tabel == 'HasilPemeriksaanUSG') {
            $HasilPemeriksaanUSG = [
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tanggal' => $request->tanggal,
                'kiriman_dari' => $request->kiriman_dari,
                'hta' => $request->hta,
                'diagnosa_klinis' => $request->diagnosa_klinis,
                'jenis_prestasi' => $request->jenis_prestasi,
                'kantong_gestasi' => $request->kantong_gestasi,
                'panjang_femur' => $request->panjang_femur,
                'derajat_maturitas' => $request->derajat_maturitas,
                'peluang_sex' => $request->peluang_sex,
                'ukuran_bokongkepala' => $request->ukuran_bokongkepala,
                'lingkar_abdomen' => $request->lingkar_abdomen,
                'jumlah_air_ketuban' => $request->jumlah_air_ketuban,
                'diameter_biparietal' => $request->diameter_biparietal,
                'tafsiran_berat_janin' => $request->tafsiran_berat_janin,
                'usia_kehamilan' => $request->usia_kehamilan,
                'indek_cairan_ketuban' => $request->indek_cairan_ketuban,
                'plasenta_berimplatansi' => $request->plasenta_berimplatansi,
                'kelainan_kongenital' => $request->kelainan_kongenital,
                'kesimpulan' => $request->kesimpulan
            ];
            return $this->func_create($request, $HasilPemeriksaanUSG, 'hasil_pemeriksaan_usg', 'usg');
        }
        elseif ($request->tabel == 'HasilPemeriksaanPersetujuan') {

            $sekuel = new Sekuel();
            $tanggal = Carbon::now()->toDateString();
            // dd($request->no_pernyataan);
            if($request->no_pernyataan === null || $request->no_pernyataan === "-") {
                // dd(1);
                $no_pernyataan = $sekuel->getnopermintaan('PM','persetujuan_penolakan_tindakan','no_pernyataan', $tanggal);
                // dd($no_pernyataan);
            } else {
                // dd(2);
                $no_pernyataan = $request->no_pernyataan;
                // dd($no_pernyataan);
            }
            // dd($no_pernyataan);
            // dd($request->saksi_perawat);
            // dd($pem_persetujuan);

            $HasilPemeriksaanPersetujuan = [
                'no_pernyataan' => $no_pernyataan,

                'no_rawat' => $request->no_rawat,
                'tanggal' => $request->tanggal,
                'kd_dokter' => $request->nip,

                'diagnosa' => $request->diagnosa,
                'indikasi_tindakan' => $request->indikasi_tindakan,
                'tujuan' => $request->tujuan,
                'komplikasi' => $request->komplikasi,
                'alternatif_dan_risikonya' => $request->alternatif_dan_risikonya,
                'biaya' => $request->biaya,
                'tindakan' => $request->tindakan,
                'tata_cara' => $request->tata_cara,
                'risiko' => $request->risiko,
                'prognosis' => $request->prognosis,
                'lain_lain' => $request->lain_lain,

                'hubungan_penerima_informasi' => $request->hubungan_penerima_informasi,
                'alasan_diwakilkan_penerima_informasi' => $request->alasan_diwakilkan_penerima_informasi,
                'penerima_informasi' => $request->penerima_informasi,
                'alamat_penerima_informasi' => $request->alamat_penerima_informasi,
                'tanggal_lahir_penerima_informasi' => $request->tanggal_lahir_penerima_informasi,
                'jk_penerima_informasi' => $request->jk_penerima_informasi,
                'no_hp' => $request->no_hp,
                'umur_penerima_informasi' => $request->umur_penerima_informasi,

                'nip' => $request->saksi_perawat
            ];
            // dd($HasilPemeriksaanPersetujuan);
            return $this->func_create($request, $HasilPemeriksaanPersetujuan, 'persetujuan_penolakan_tindakan', 'persetujuan');
        }
        elseif ($request->tabel == 'HasilPemeriksaanSlitLamp') {
            $HasilPemeriksaanSlitLamp = [
                'no_rawat' => $request->no_rawat,
                'tanggal' => $request->tanggal,
                'kd_dokter' => $request->nip,

                'diagnosa_klinis' => $request->diagnosa_klinis,
                'kiriman_dari' => $request->kiriman_dari,
                'hasil_pemeriksaan' => $request->hasil_pemeriksaan,
            ];
            // dd($HasilPemeriksaanSlitLamp);
            return $this->func_create($request, $HasilPemeriksaanSlitLamp, 'hasil_pemeriksaan_slit_lamp', 'slit-lamp');
        }
        elseif ($request->tabel == 'HasilPemeriksaanOCT') {
            $HasilPemeriksaanOCT = [
                'no_rawat' => $request->no_rawat,
                'tanggal' => $request->tanggal,
                'kd_dokter' => $request->nip,

                'diagnosa_klinis' => $request->diagnosa_klinis,
                'kiriman_dari' => $request->kiriman_dari,
                'hasil_pemeriksaan' => $request->hasil_pemeriksaan,
            ];
            // dd($HasilPemeriksaanOCT);
            return $this->func_create($request, $HasilPemeriksaanOCT, 'hasil_pemeriksaan_oct', 'oct');
        }
        elseif ($request->tabel == 'HasilPemeriksaanOperasi') {
            $paket_operasi = DB::table('paket_operasi')->where('kode_paket', $request->kode_paket)->first();
            $hasilPemeriksaanOperasi = [
                'no_rawat' => $request->no_rawat,
                'tgl_operasi' => $request->tanggal,
                'jenis_anasthesi' => $request->jenis_anasthesi,
                'kategori' => $request->kategori,
                'operator1' => $request->operator1,
                'operator2' => $request->operator2,
                'operator3' => "-",
                'asisten_operator1' => $request->asisten_operator1,
                'asisten_operator2' => $request->asisten_operator2,
                'asisten_operator3' => $request->asisten_operator3,
                'instrumen' => $request->instrumen,
                'dokter_anak' => "-",
                'perawaat_resusitas' => $request->perawaat_resusitas,
                'dokter_anestesi' => $request->dokter_anestesi,
                'asisten_anestesi' => "-",
                'asisten_anestesi2' => "-",
                'bidan' => $request->bidan,
                'bidan2' => "-",
                'bidan3' => "-",
                'perawat_luar' => "-",
                'omloop' => "-",
                'omloop2' => "-",
                'omloop3' => "-",
                'omloop4' => "-",
                'omloop5' => "-",
                'dokter_pjanak' => "-",
                'dokter_umum' => "-",
                'kode_paket' => $request->kode_paket,
                'biayaoperator1' => $paket_operasi->operator1,
                'biayaoperator2' => $paket_operasi->operator2,
                'biayaoperator3' => $paket_operasi->operator3,
                'biayaasisten_operator1' => $paket_operasi->asisten_operator1,
                'biayaasisten_operator2' => $paket_operasi->asisten_operator2,
                'biayaasisten_operator3' => $paket_operasi->asisten_operator3,
                'biayainstrumen' => $paket_operasi->instrumen,
                'biayadokter_anak' => $paket_operasi->dokter_anak,
                'biayaperawaat_resusitas' => $paket_operasi->perawaat_resusitas,
                'biayadokter_anestesi' => $paket_operasi->dokter_anestesi,
                'biayaasisten_anestesi' => $paket_operasi->asisten_anestesi,
                'biayaasisten_anestesi2' => $paket_operasi->asisten_anestesi2,
                'biayabidan' => $paket_operasi->bidan,
                'biayabidan2' => $paket_operasi->bidan2,
                'biayabidan3' => $paket_operasi->bidan3,
                'biayaperawat_luar' => $paket_operasi->perawat_luar,
                'biayaalat' => $paket_operasi->alat,
                'biayasewaok' => $paket_operasi->sewa_ok,
                'akomodasi' => $paket_operasi->akomodasi,
                'bagian_rs' => $paket_operasi->bagian_rs,
                'biaya_omloop' => $paket_operasi->omloop,
                'biaya_omloop2' => $paket_operasi->omloop2,
                'biaya_omloop3' => $paket_operasi->omloop3,
                'biaya_omloop4' => $paket_operasi->omloop4,
                'biaya_omloop5' => $paket_operasi->omloop5,
                'biayasarpras' => $paket_operasi->sarpras,
                'biaya_dokter_pjanak' => $paket_operasi->dokter_pjanak,
                'biaya_dokter_umum' => $paket_operasi->dokter_umum,
                'status' => "Ralan"
            ];

            $hasilLaporanOperasi = [
                'no_rawat' => $request->no_rawat,
                'tanggal' => $request->tanggal,
                'diagnosa_preop' => $request->diagnosa_preop,
                'diagnosa_postop' => $request->diagnosa_postop,
                'jaringan_dieksekusi' => $request->jaringan_dieksekusi,
                'selesaioperasi' => $request->selesaioperasi,
                'permintaan_pa' => $request->permintaan_pa,
                'nomor_implan' => $request->nomor_implan,
                'laporan_operasi' => $request->laporan_operasi
            ];
            $this->func_create($request, $hasilPemeriksaanOperasi, 'operasi', 'operasi');
            return $this->func_create($request, $hasilLaporanOperasi, 'laporan_operasi', 'operasi');
        }
        elseif ($request->tabel == 'DataPemeriksaanRawatJalan') {
            // jika diagnosa terisi, cek no rawat sebelumnya apakah sudah ada diagnosa yang sama dengan diagnosa no rawat baru
            $status_penyakit = "Baru";
            $duplicatediagnosa = [];
            if($request->diagnosa_utama != null){
                $cekdiagnosa = DB::table('diagnosa_pasien')->where('no_rawat', $request->no_rawat)->where('status', 'Ralan')->orderby('prioritas', 'ASC')->get();

                // jika cekdiagnosa kosong maka set prioritas menjadi 0
                if($cekdiagnosa->isEmpty()){
                    $cekdiagnosa[] = new \stdClass();
                    $cekdiagnosa[0]->prioritas = "0";
                }else{
                    foreach ($cekdiagnosa as $no => $kode) {
                        foreach ($request->diagnosa_utama as $key => $value) {
                            if($kode->kd_penyakit == $value){
                                $duplicatediagnosa[] = $key;
                            }
                        }
                    }
                }
                // menghapus diagnosa yang sama
                $diagnosafilter = array_diff_key($request->diagnosa_utama, $duplicatediagnosa);
                $diagnosafilter = array_values($diagnosafilter);

                // perulangan untuk menyimpan multiple select diagnosa
                $isipenilaian = "";
                foreach ($diagnosafilter as $key => $value) {
                    $diagnosa = [
                        'no_rawat' => $request->no_rawat,
                        'kd_penyakit' => $value,
                        'status' => 'Ralan',
                        'prioritas' => $cekdiagnosa[0]->prioritas + $key + 1,
                        'status_penyakit' => 'Baru',
                    ];

                    DB::table('diagnosa_pasien')->insert($diagnosa);
                    $isipenilaian .= $value . "\n";
                }

                if($request->penilaian != '-'){
                    $request->penilaian .= "\r\n";
                }
                $request->penilaian .= $isipenilaian ;
            }

            if($request->jumlah != null || $request->resep || $request->jumlahracik != null || $request->resepracik){
                $peresepan2 = 0;
                $noorderResep = $this->ambilorderobatterakhir($request->tgl_perawatan2);
                $request->request->add(['noorderResep' => $noorderResep]);
                $request->request->add(['peresepan2' => $peresepan2]);
                if($request->jumlah != null || $request->resep){
                    // jika peresapan total 2 (biasa & racik) maka tidak perlu jalankan 2x resep_obat
                    $peresepan2++;
                    $request->peresepan2 = $peresepan2;

                    $request->tabel = 'ResepDokter';
                    $request->jam_peresepan = $request->jam_rawat;
                    $request->tgl_peresepan =  $request->tgl_perawatan2;
                    $this->create($request);
                    // Menambahkan obat ke plan
                    // $listResep = " \r\n";
                    // foreach ($request->jumlah as $key => $value) {
                    //     $namaObat = DB::table('databarang')->select('nama_brng')->where('kode_brng', $request->resep[$key])->first();
                    //     if (!str_contains($namaObat->nama_brng, "Handsco") && !str_contains($namaObat->nama_brng, "Spuit")) {
                    //         $listResep .= $namaObat->nama_brng . " " . $request->aturan_pakai[$key] . "\r\n";
                    //     }
                    // }
                    $sekuel = new Sekuel();
                    $listResep = $sekuel->obatkeplan($request->jumlah, $request->resep, $request->aturan_pakai);
                    $request->rtl = $request->rtl . $listResep;
                }
                if($request->jumlahracik != null || $request->resepracik){
                    // jika peresapan total 2 (biasa & racik) maka tidak perlu jalankan 2x resep_obat
                    $peresepan2++;
                    $request->peresepan2 = $peresepan2;

                    $request->tabel = 'ResepRacikanDokter';
                    $request->jam_peresepan = $request->jam_rawat;
                    $request->tgl_peresepan =  $request->tgl_perawatan2;
                    $this->create($request);
                    // Menambahkan obat ke plan
                    $listResep = " \r\n";
                    foreach ($request->jumlahracik as $key => $value) {
                        $namaObat = DB::table('databarang')->select('nama_brng')->where('kode_brng', $request->resepracik[$key])->first();
                        $listResep .= $namaObat->nama_brng . " dosis:" . $request->jumlahracik[$key] . "\r\n";
                    }
                    $request->rtl = $request->rtl . $listResep;
                }
            }

            if($request->pemeriksaanrad != null){
                $request->tabel = 'PermintaanRadiologi';
                $request->tgl_permintaan = $request->tgl_perawatan2;
                $request->jam_permintaan = $request->jam_rawat;
                $this->create($request);
            }
            if($request->pemeriksaanlab != null){
                $request->tabel = 'PermintaanLab';
                $request->tgl_permintaan = $request->tgl_perawatan2;
                $request->jam_permintaan = $request->jam_rawat;
                $this->create($request);
            }
            $DataPemeriksaanRawatJalan = [
                'tgl_perawatan' => $request->tgl_perawatan,
                'jam_rawat' => $request->jam_rawat,
                'no_rawat' => $request->no_rawat,
                'nip' => $request->nip,
                'keluhan' => $request->keluhan,
                'pemeriksaan' => $request->pemeriksaan,
                'suhu_tubuh' => $request->suhu_tubuh,
                'tensi' => $request->tensi,
                'berat' => $request->berat,
                'tinggi' => $request->tinggi,
                'respirasi' => $request->respirasi,
                'nadi' => $request->nadi,
                'spo2' => $request->spo2,
                'gcs' => $request->gcs,
                'kesadaran' => $request->kesadaran,
                'lingkar_perut' => $request->lingkar_perut,
                'alergi' => $request->alergi,
                'penilaian' => $request->penilaian,
                'rtl' => $request->rtl,
                'instruksi' => $request->instruksi,
                'evaluasi' => $request->evaluasi
            ];
            return $this->func_create($request, $DataPemeriksaanRawatJalan, 'pemeriksaan_ralan', 'form-soap');
        }
        elseif ($request->tabel == 'HasilEdukasi') {
            // dd($request->all());
            $HasilEdukasi = [
                'tanggal' => $request->tanggal,
                'no_rawat' => $request->no_rawat,
                'nik' => $request->nip,
                'materi_edukasi' => $request->materi_edukasi,
                'keterangan' => $request->keterangan,
                'diberikan_pada' => $request->diberikan_pada,
                'keterangan_diberikan_pada' => $request->keterangan_diberikan_pada,
                'lama_edukasi' => $request->lama_edukasi,
                'metode_edukasi' => $request->metode_edukasi,
                'hasil_verifikasi' => $request->hasil_verifikasi,
                'status' => $request->status
            ];
            return $this->func_create($request, $HasilEdukasi, 'pelaksanaan_informasi_edukasi', 'edukasi');
        }
        elseif ($request->tabel == 'PermintaanLab') {
            // dd($request->all());
            $data = date('Ymd', strtotime($request->tgl_permintaan));
            $noorder = DB::table('permintaan_lab')->where('tgl_permintaan', $request->tgl_permintaan)->orderby('noorder', 'DESC');
            if($noorder->count() == 0){
                $noorderPK = "PK". $data . sprintf("%04s", 1);
            }else{
                $lastOrder = substr($noorder->first()->noorder, -4) +1;
                $noorderPK = "PK". $data . sprintf("%04s", $lastOrder);
            }
            $pemeriksaanlab = [];
            $detailpermintaanlab = [];
            $kd_jenis_prw = [];
            if($request->pemeriksaanlab){
                foreach ($request->pemeriksaanlab as $key => $value) {
                    list($a, $b) = explode('***', $value);
                    array_push($kd_jenis_prw, $a);
                    if($b){
                        $dtdetailpermintaanlab = ['noorder'=>$noorderPK, 'kd_jenis_prw'=> $a, 'id_template' => $b ,'stts_bayar' => 'Belum'];
                        array_push($detailpermintaanlab, $dtdetailpermintaanlab);
                    }
                }

                // mengambil kode unik untuk dimasukkan ke pemeriksaan lab
                $uniquepemeriksaanlab = array_unique($kd_jenis_prw);
                foreach ($uniquepemeriksaanlab as $key => $value) {
                    $dtpemeriksaanlab = ['noorder'=>$noorderPK, 'kd_jenis_prw'=> $value, 'stts_bayar' => 'Belum'];
                    array_push($pemeriksaanlab, $dtpemeriksaanlab);
                }
            }
            $permintaanLab = [
                'noorder' => $noorderPK,
                'no_rawat' => $request->no_rawat,
                'tgl_permintaan' => $request->tgl_permintaan,
                'jam_permintaan' => $request->jam_permintaan,
                'dokter_perujuk' => $request->nip,
                'status' => "ralan",
                'informasi_tambahan' => $request->informasi_tambahanlab,
                'diagnosa_klinis' => $request->diagnosa_klinislab
            ];
            DB::table('permintaan_lab')->insert($permintaanLab);
            DB::table('permintaan_pemeriksaan_lab')->insert($pemeriksaanlab);
            DB::table('permintaan_detail_permintaan_lab')->insert($detailpermintaanlab);
            $request->session()->flash('success', 'Berhasil menyimpan permintaan laboratorium');
            return redirect()->back();
        }
        elseif ($request->tabel == 'PermintaanRadiologi') {
            // dd($request->all());
            $data = date('Ymd', strtotime($request->tgl_permintaan));
            // dd($data);
            $noorder = DB::table('permintaan_radiologi')->where('tgl_permintaan', $request->tgl_permintaan)->orderby('noorder', 'DESC');
            if($noorder->count() == 0){
                $noorderPR = "PR". $data . sprintf("%04s", 1);
            }else{
                $lastOrder = substr($noorder->first()->noorder, -4) +1;
                $noorderPR = "PR". $data . sprintf("%04s", $lastOrder);
            }
            // dd($noorderPR);
            $pemeriksaanrad = [];
            if($request->pemeriksaanrad){
                foreach ($request->pemeriksaanrad as $key => $value) {
                    $dtpemeriksaanrad = ['noorder'=>$noorderPR, 'kd_jenis_prw'=> $value, 'stts_bayar' => 'Belum'];
                    array_push($pemeriksaanrad, $dtpemeriksaanrad);
                }
            }
            $permintaanRad = [
                'noorder' => $noorderPR,
                'no_rawat' => $request->no_rawat,
                'tgl_permintaan' => $request->tgl_permintaan,
                'jam_permintaan' => $request->jam_permintaan,
                'dokter_perujuk' => $request->nip,
                'status' => "ralan",
                'informasi_tambahan' => $request->informasi_tambahanrad,
                'diagnosa_klinis' => $request->diagnosa_klinisrad
            ];
            DB::table('permintaan_radiologi')->insert($permintaanRad);
            DB::table('permintaan_pemeriksaan_radiologi')->insert($pemeriksaanrad);
            $request->session()->flash('success', 'Berhasil menyimpan permintaan Radiologi');
            return redirect()->back();
        }
        elseif ($request->tabel == 'ResepDokter') {
            $reg_periksa = DB::table('reg_periksa')->where('no_rawat', $request->no_rawat)->first();
            if($reg_periksa->status_bayar == 'Sudah Bayar'){
                $request->session()->flash('error', 'Data billing sudah terferifikasi,  Silahkan hubungi bagian kasir / keuangan');
                return redirect()->back();
            }

            if($request->noorderResep){
                $noorderResep = $request->noorderResep;
            }else{
                $noorderResep = $this->ambilorderobatterakhir($request->tgl_perawatan2);
            }
            // dd($noorderResep);
            $resepdokter = [];
            if($request->jumlah){
                foreach ($request->jumlah as $key => $value) {
                    // jika aturan pakai kosong, ubah menjadi '-'
                    if($request->aturan_pakai[$key] == null)
                    {
                        $dtresepdokter = ['no_resep'=>$noorderResep, 'kode_brng'=> $request->resep[$key], 'jml' => $request->jumlah[$key], 'aturan_pakai' => '-'];
                    }else{
                        $dtresepdokter = ['no_resep'=>$noorderResep, 'kode_brng'=> $request->resep[$key], 'jml' => $request->jumlah[$key], 'aturan_pakai' => $request->aturan_pakai[$key]];
                    }
                    array_push($resepdokter, $dtresepdokter);
                }
            }

            $resep_obat = [
                'no_resep' => $noorderResep,
                'tgl_perawatan' => '0000-00-00',
                'jam' => '00:00:00',
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tgl_peresepan' => $request->tgl_perawatan2,
                'jam_peresepan' => $request->jam_rawat,
                'status' => 'ralan',
                'tgl_penyerahan' => '0000-00-00',
                'jam_penyerahan' => '00:00:00',
            ];
            DB::table('resep_obat')->insert($resep_obat);
            DB::table('resep_dokter')->insert($resepdokter);
            $request->session()->flash('success', 'Berhasil menyimpan Resep');
            return redirect()->back();
        }
        elseif ($request->tabel == 'ResepRacikanDokter') {
            // dd($request->all());
            $reg_periksa = DB::table('reg_periksa')->where('no_rawat', $request->no_rawat)->first();
            if($reg_periksa->status_bayar == 'Sudah Bayar'){
                $request->session()->flash('error', 'Data billing sudah terferifikasi,  Silahkan hubungi bagian kasir / keuangan');
                return redirect()->back();
            }

            if($request->noorderResep){
                $noorderResep = $request->noorderResep;
            }else{
                $noorderResep = $this->ambilorderobatterakhir($request->tgl_perawatan2);
            }
            // dd($noorderResep);
            $resepdokter = [];
            if($request->jumlahracik){
                foreach ($request->jumlahracik as $key => $value) {
                    $kps = DB::table('databarang')->select('kapasitas')->where('kode_brng',  $request->resepracik[$key])->first();
                    $totalkps = ($request->jumlahracik[$key] * $request->jml_dr) / $kps->kapasitas;
                    $dtresepdokter = ['no_resep'=>$noorderResep, 'no_racik'=>$request->no_racik, 'kode_brng'=> $request->resepracik[$key], 'p1' => '1', 'p2' => '1', 'kandungan'=> $request->jumlahracik[$key], 'jml' => $totalkps];
                    array_push($resepdokter, $dtresepdokter);
                }
            }
            // dd($resepdokter);

            $resep_obat = [
                'no_resep' => $noorderResep,
                'tgl_perawatan' => '0000-00-00',
                'jam' => '00:00:00',
                'no_rawat' => $request->no_rawat,
                'kd_dokter' => $request->nip,
                'tgl_peresepan' => $request->tgl_perawatan2,
                'jam_peresepan' => $request->jam_rawat,
                'status' => 'ralan',
                'tgl_penyerahan' => '0000-00-00',
                'jam_penyerahan' => '00:00:00',
            ];

            $resep_dokter_racikan = [
                'no_resep' => $noorderResep,
                'no_racik' => '1',
                'nama_racik' => $request->nama_racik,
                'kd_racik' => $request->kd_racik,
                'jml_dr' => $request->jml_dr,
                'aturan_pakai' => $request->aturan_pakai_racikan,
                'keterangan' => $request->keterangan,
            ];

            // jika total ada 2 peresepan maka dtidak perlu dilankan tambah tabel resep_obat
            if($request->peresepan2 < 2){
                DB::table('resep_obat')->insert($resep_obat);
            }
            DB::table('resep_dokter_racikan')->insert($resep_dokter_racikan);
            DB::table('resep_dokter_racikan_detail')->insert($resepdokter);
            $request->session()->flash('success', 'Berhasil menyimpan Resep Racikan');
            return redirect()->back();
        }
        elseif ($request->tabel == 'PenangananDokter') {
            // dd($request->all());
            $reg_periksa = DB::table('reg_periksa')->where('no_rawat', $request->no_rawat)->first();
            if($reg_periksa->status_bayar == 'Sudah Bayar'){
                $request->session()->flash('error', 'Data billing sudah terferifikasi,  Silahkan hubungi bagian kasir / keuangan');
                return redirect()->back();
            }

            $penanganandokter = [];
            if($request->pemeriksaan){
                foreach ($request->pemeriksaan as $key => $value) {
                    $jnspenanganan = DB::table('jns_perawatan')->select('kd_jenis_prw', 'material', 'bhp', 'tarif_tindakandr', 'kso', 'menejemen', 'total_byrdr')->where('kd_jenis_prw', $value)->first();

                    $dtpenanganandokter = [
                        'no_rawat'=> $request->no_rawat,
                        'kd_jenis_prw'=> $value,
                        'kd_dokter'=> $request->nip,
                        'tgl_perawatan'=> $request->tgl_perawatan,
                        'jam_rawat'=> $request->jam_rawat,
                        'material'=> $jnspenanganan->material,
                        'bhp'=> $jnspenanganan->bhp,
                        'tarif_tindakandr'=> $jnspenanganan->tarif_tindakandr,
                        'kso'=> $jnspenanganan->kso,
                        'menejemen'=> $jnspenanganan->menejemen,
                        'biaya_rawat'=> $jnspenanganan->total_byrdr,
                        'stts_bayar' => 'Belum'
                    ];
                    array_push($penanganandokter, $dtpenanganandokter);
                }
            }else{
                $request->session()->flash('error', 'Belum memilih penaganan dokter');
                return redirect()->back();
            }
            DB::table('rawat_jl_dr')->insert($penanganandokter);
            $request->session()->flash('success', 'Berhasil menyimpan penanganan dokter');
            return redirect()->back();
        }
        else{
            dd("kosong");
        }
    }

    public function simpanawalmediskesoap(Request $request)
    {
        DB::table('pemeriksaan_ralan')->insert([
            'tgl_perawatan' => $request->tanggal,
            'jam_rawat' => $request->jam_rawat,
            'no_rawat' => $request->no_rawat,
            'nip' => $request->nip,
            'keluhan' => $request->keluhan_utama,
            'pemeriksaan' => $request->rps .", ". $request->ket_lokalis ?? $request->lainnya,
            'suhu_tubuh' => $request->suhu,
            'tensi' => $request->td,
            'berat' => $request->bb,
            'tinggi' => $request->tb,
            'respirasi' => $request->rr,
            'nadi' => $request->nadi,
            'spo2' => $request->spo ?? '-',
            'gcs' => $request->gcs,
            'kesadaran' => $request->kesadaran ?? '-',
            'lingkar_perut' => '-',
            'alergi' => $request->alergi,
            'penilaian' => $request->diagnosis,
            'rtl' => $request->tata ?? $request->terapi,
            'instruksi' => $request->edukasi ?? $request->konsul ?? '-',
            'evaluasi' => '-'
        ]);
    }

    private function permintan(Request $request){
        $uniquelab = $request->lab;
        $getdate = date('Y-m-d');
        $gettime = date('H:i:s');

        $request->request->add(['tgl_peresepan' => $getdate]);
        $request->request->add(['jam_peresepan' => $gettime]);
        $request->request->add(['tgl_perawatan2' => $getdate]);
        $request->request->add(['jam_rawat' => $gettime]);
        $request->request->add(['tgl_permintaan' => $getdate]);
        $request->request->add(['jam_permintaan' => $gettime]);

        if($request->jumlah != null || $request->resep){
            $request->tabel = 'ResepDokter';
            $this->create($request);

            // Menambahkan obat ke terapi
            // $listResep = " \r\n";
            // foreach ($request->jumlah as $key => $value) {
            //     $namaObat = DB::table('databarang')->select('nama_brng')->where('kode_brng', $request->resep[$key])->first();
            //     $listResep .= $namaObat->nama_brng . " " . $request->aturan_pakai[$key] . "\r\n";
            // }
            $sekuel = new Sekuel();
            $listResep = $sekuel->obatkeplan($request->jumlah, $request->resep, $request->aturan_pakai);
            $request->terapi = $request->terapi . $listResep;
        }
        if($request->pemeriksaanrad != null){
            $request->tabel = 'PermintaanRadiologi';
            $this->create($request);

            // Menambahkan obat ke rad
            $listRad = " ";
            foreach ($request->pemeriksaanrad as $key => $value) {
                $namaRad = DB::table('jns_perawatan_radiologi')->select('nm_perawatan')->where('kd_jenis_prw', $request->pemeriksaanrad[$key])->first();
                $listRad .= $namaRad->nm_perawatan . ", ";
            }
            $request->rad = $request->rad . $listRad;
        }
        if($request->pemeriksaanlab != null){
            $request->tabel = 'PermintaanLab';
            $this->create($request);

            // Menambahkan obat ke lab
            $listLab = [$request->lab];
            $uniquelab = [];
            foreach ($request->pemeriksaanlab as $key => $value) {
                list($a, $b) = explode('***', $value);
                $namaLab = DB::table('jns_perawatan_lab')->select('nm_perawatan')->where('kd_jenis_prw', $a)->first();
                array_push($listLab, $namaLab->nm_perawatan);
            }
            $uniquelab = array_unique($listLab);
            $uniquelab = implode(", ",$uniquelab);
        }
        return['terapi'=> $request->terapi, 'lab'=>$uniquelab, 'rad'=>$request->rad];
    }

    private function ambilorderobatterakhir($tanggal){
        $data = date('Ymd', strtotime($tanggal));
        // dd($data);
        $noorder = DB::table('resep_obat')->where('no_resep',  'like', '%' . $data . '%')->orderby('no_resep', 'DESC');

        if($noorder->count() == 0){
            $noorderResep = $data . sprintf("%04s", 1);
        }else{
            $noorderResep = $noorder->first()->no_resep+1;
        }

        return $noorderResep;
    }

    private function func_create(Request $request, $data, $namatabel, $route){
        // dd($request->all());
        DB::beginTransaction();
        try{
            // dd($data->all());
            // if (DB::table($namatabel)->where('no_rawat', '=', $data['no_rawat'])->exists()) {
            //     DB::table($namatabel)->where('no_rawat','=', $data['no_rawat'])->update($data);
            // }else{
            //     DB::table($namatabel)->insert($data);
            // }

            if($request->action == 'simpan'){
                DB::table($namatabel)->insert($data);
            }
            elseif($request->action == 'update'){
                $dataupdate = DB::table($namatabel)->where('no_rawat','=', $data['no_rawat']);
                if($dataupdate->first() != null){
                    $dataupdate->update($data);
                }else{
                    $request->session()->flash('error', 'Belum ada data yang diupdate, silahkan simpan data');
                    return redirect()->back()->withInput();
                }
            }
            elseif($request->action == 'update_with_time'){
                if($request->tgl_perawatan_lama != "-" && $request->jam_rawat_lama !="-"){
                    $dataupdate = DB::table($namatabel)->where([['no_rawat','=', $data['no_rawat']], ['tgl_perawatan', '=',$request->tgl_perawatan_lama], ['jam_rawat', '=',$request->jam_rawat_lama]]);
                    if($dataupdate->first() != null){
                        $dataupdate->update($data);
                    }else{
                        $request->session()->flash('error', 'Belum ada data yang diupdate, silahkan simpan data');
                        return redirect()->back()->withInput();
                    }
                }else{
                    $request->session()->flash('error', 'Silahkan pilih data untuk diupdate');
                    return redirect()->back()->withInput();
                }
            }

            DB::commit();
            $request->session()->flash('success', 'Berhasil menyimpan data');
            return redirect()->route($route, ['no_rawat' => $request->no_rawat]);

        }catch(\Exception $e){
            // dd($e);
            DB::rollback();
            $request->session()->flash('error', 'Gagal Simpan, Sudah Ada Data Sebelumnya');
            return redirect()->back()->withInput();
        }
    }

    public function listdata(Request $request){
        // dd($request->all());

        if($request->tabel == 'DataPemeriksaanRawatJalan'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('pemeriksaan_ralan as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.nip','=', 'd.nik')
                ->orderby('c.tgl_perawatan', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            return $this->func_listdata($request, 'form/listsoap', $data, 'Tidak Ada Riwayat Soap');
        }
        if($request->tabel == 'DataKontrolRawatJalan'){
            $listnorawat = DB::table('reg_periksa')->select('no_rawat')
            ->where('no_rkm_medis', $request->no_rkm_medis)
            ->orderby('tgl_registrasi', 'DESC')->limit(20)->get();

            $arraylistnorawat = [];
            foreach ($listnorawat as $key => $value) {
                array_push($arraylistnorawat, $value->no_rawat);
            }

            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('pemeriksaan_ralan as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.nip','=', 'd.nik')
                ->orderby('a.no_rawat', 'DESC')
                ->whereIn('a.no_rawat', $arraylistnorawat)->get();

            $datamedis = DB::table('reg_periksa as a')->select('a.no_rawat', 'bd.*', 'd.nama')
                ->leftjoin('penilaian_medis_ralan_bedah as bd', 'a.no_rawat','=', 'bd.no_rawat')
                ->leftjoin('pegawai as d', 'bd.kd_dokter','=', 'd.nik')
                ->orderby('a.no_rawat', 'DESC')
                ->where('bd.no_rawat', '!=', null)
                ->whereIn('a.no_rawat', $arraylistnorawat)->get();

            // dd($datamedis);

            if($data->isEmpty()){
                $request->session()->flash('error', 'Tidak Ada Riwayat Soap');
                return redirect()->back();
            }else{
                return view('form/listkontrol', [
                    'data' => $data,
                    'datamedis' => $datamedis,
                ]);
            }
        }
        elseif($request->tabel == 'DataResumeMedisPasienRawatJalan'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('resume_pasien as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            return $this->func_listdata($request, 'form/listresume', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanParu'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_ralan_paru as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            // dd($data->get());
            return $this->func_listdata($request, 'form/listrjawalmedisparu', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanBedah'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_ralan_bedah as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            // dd($data->get());
            return $this->func_listdata($request, 'form/listrjawalmedisbedah', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanObsgyn'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_ralan_kandungan as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            // dd($data->get());
            return $this->func_listdata($request, 'form/listrjawalmedisobsgyn', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanSyaraf'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_ralan_neurologi as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            // dd($data->get());
            return $this->func_listdata($request, 'form/listrjawalmedissyaraf', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanAnak'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_ralan_anak as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            // dd($data->get());
            return $this->func_listdata($request, 'form/listrjawalmedisanak', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanMata'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_ralan_mata as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            // dd($data->get());
            return $this->func_listdata($request, 'form/listrjawalmedismata', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanDalam'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_ralan_penyakit_dalam as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            return $this->func_listdata($request, 'form/listrjawalmedisdalam', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanUmum'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_igd as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            return $this->func_listdata($request, 'form/listrjawalmedisumum', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanJantung'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('penilaian_medis_ralan_jantung as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            return $this->func_listdata($request, 'form/listrjawalmedisjantung', $data, 'Tidak Ada Riwayat Resume');
        }
        elseif($request->tabel == 'PemeriksaanEKG'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('hasil_pemeriksaan_ekg as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            return $this->func_listdata($request, 'form/listpemeriksaanekg', $data, 'Tidak Ada EKG');
        }
        elseif($request->tabel == 'PemeriksaanUSG'){
            $data = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur', 'c.*', 'd.nama')
                ->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')
                ->join('hasil_pemeriksaan_usg as c', 'a.no_rawat','=', 'c.no_rawat')
                ->leftjoin('pegawai as d', 'c.kd_dokter','=', 'd.nik')
                ->orderby('c.no_rawat', 'DESC')
                ->where('a.no_rawat', $request->no_rawat);
            return $this->func_listdata($request, 'form/listpemeriksaanusg', $data, 'Tidak Ada USG');
        }
        else{
            dd("kosong");
        }
    }

    private function func_listdata(Request $request, $redirect, $data, $pesan)
    {
        $listdata = $data->get();
        $dataawal = $data->first();

        if($dataawal == null){
            $request->session()->flash('error', $pesan);
            return redirect()->back();
        }else{
            return view($redirect, [
                'data' => $listdata,
                'detailpasien' => $dataawal
            ]);
        }
    }

    public function persetujuan(Request $request){
        // dd($request->all());
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');
        $cekriwayat_persetujuan = 0;

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('persetujuan_penolakan_tindakan')->where('no_rawat', '=', $no_rawat)->exists()) {
            $cekriwayat_persetujuan = 1;
            $pem_persetujuan = DB::table('persetujuan_penolakan_tindakan')->select('persetujuan_penolakan_tindakan.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'persetujuan_penolakan_tindakan.kd_dokter')->first();
        }else{
            $pem_persetujuan = DB::table('persetujuan_penolakan_tindakan')->first();
            foreach ($pem_persetujuan as $key => $value) {
                $pem_persetujuan->$key = "";
            }
            $pem_persetujuan->kd_dokter = $kd_dokter;
            $pem_persetujuan->nama = Auth::guard('pegawai')->user()->nama;
        }

        $saksi_perawat = DB::table('petugas as p')->select('p.nip', 'p.nama')->where('status', '1')->get();
        // dd($saksi_perawat);
        // $old_saksi_perawat = DB::table('persetujuan_penolakan_tindakan')->first();
        // $old_saksi_perawat = DB::table('petugas')->where('status', '1')->first();
        // dd($old_saksi_perawat);
        // $sekuel = new Sekuel();
        // $tanggal = Carbon::now()->toDateString();
        // $nopermintaan = $sekuel->getnopermintaan('PM','konsultasi_medik','no_permintaan', $tanggal);
        // dd($nopermintaan);
        // dd($pem_persetujuan->nip);

        $dataTemplate = DB::table('template_persetujuan_penolakan_tindakan')->get();

        // $dataTemplate2 = DB::table('template_persetujuan_penolakan_tindakan')->where('kode_template')->first();
        // dd($dataTemplate2);

        return view('form/pemeriksaan_persetujuan', [
            'detailpasien' => $detailpasien,
            'pem_persetujuan' => $pem_persetujuan,
            'cekriwayat_persetujuan' => $cekriwayat_persetujuan,
            'saksi_perawat' => $saksi_perawat,
            // 'old_saksi_perawat' => $old_saksi_perawat,
            // 'nopermintaan' => $nopermintaan,
            'no_rawat' => $no_rawat,
            'dataTemplate' => $dataTemplate
        ]);
    }
    //ambil gambar persetujuan
    public function ambil_gambar_persetujuan($url_persetujuan, Request $request) {
        // dd($url_persetujuan, $request->all());
        // dd(DB::table('bukti_persetujuan_penolakan_tindakan_penerimainformasi')->where('no_pernyataan', $request->noPernyataan)->get());
        // dd(DB::table('bukti_persetujuan_penolakan_tindakan_saksikeluarga')->where('no_pernyataan', $request->noPernyataan)->get());
        // $cleanUrl_norawat = ltrim($request->noRawat, '/');
        DB::table('antripersetujuan')->delete();
        DB::table('antripersetujuan')->insert([
            'no_pernyataan' => $request->noPernyataan,
            'no_rawat' => $request->noRawat
        ]);
        DB::table('bukti_persetujuan_penolakan_tindakan_penerimainformasi')->where('no_pernyataan', $request->noPernyataan)->delete();
        DB::table('bukti_persetujuan_penolakan_tindakan_saksikeluarga')->where('no_pernyataan', $request->noPernyataan)->delete();
        $baseUrl = rtrim(str_replace('simrs-rsba', '', config('app.url') ?: url('/')),'/');
        $getUrl = preg_replace('#^http://#i', 'https://', $baseUrl) . "/budiasih/{$url_persetujuan}/login.php?iyem=a2hrTEdoQnpCaURiV3NnL0k4V1phNnBFZjNOTXc0UWQvOTZDODQyeWcyUXNyQkpEQldBR3ZKRVExQm8zNFI2bEZwM1pwZUJ1K0F4SFZHTnhqRnR6QVE9PQ==";
        // $getUrl = preg_replace('#^http://#i', 'https://', $baseUrl) . "/budiasih/{$url_persetujuan}/index.php?act=Kamera";
        // dd($getUrl);
        return redirect()->away($getUrl);
    }
    //kontroller data template persetujuan
    //versi 1
    public function ambil_template(Request $request): JsonResponse {
        $kodeTemplate = $request->query('kode_template');
        $dataTemplate = DB::table('template_persetujuan_penolakan_tindakan')
        ->where('kode_template', $kodeTemplate)
        ->first();
        if (!$dataTemplate) {
            return response()->json([
                'success' => false,
                'message' => 'Data template tidak ditemukan.',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => [
                'diagnosa' => $dataTemplate->diagnosa,
                'tindakan' => $dataTemplate->tindakan,
                'indikasi_tindakan' => $dataTemplate->indikasi_tindakan,
                'tata_cara' => $dataTemplate->tata_cara,
                'tujuan' => $dataTemplate->tujuan,
                'risiko' => $dataTemplate->risiko,
                'komplikasi' => $dataTemplate->komplikasi,
                'prognosis' => $dataTemplate->prognosis,
                'alternatif_dan_risikonya' => $dataTemplate->alternatif_dan_risikonya,
                'lain_lain' => $dataTemplate->lain_lain,
                'biaya' => $dataTemplate->biaya
            ]
        ]);
    }

    public function slit_lamp(Request $request){
        // dd($request->all());
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');
        $cekriwayat_slitlamp = 0;

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('hasil_pemeriksaan_slit_lamp')->where('no_rawat', '=', $no_rawat)->exists()) {
            $cekriwayat_slitlamp = 1;
            $pem_periksa = DB::table('hasil_pemeriksaan_slit_lamp')->select('hasil_pemeriksaan_slit_lamp.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'hasil_pemeriksaan_slit_lamp.kd_dokter')->first();
        } else {
            $pem_periksa = DB::table('hasil_pemeriksaan_slit_lamp')->first();
            foreach ($pem_periksa as $key => $value) {
                $pem_periksa->$key = "";
            }
            $pem_periksa->kd_dokter = $kd_dokter;
            $pem_periksa->nama = Auth::guard('pegawai')->user()->nama;
        }

        $gambar_slitlamp = DB::table('hasil_pemeriksaan_slit_lamp_gambar')->select('photo')->where('no_rawat', $no_rawat)->first();
        // dd($gambar_slitlamp);
        // $get_gambar_slitlamp = str_replace("simrs-rsba", "", env('APP_URL')) .'budiasih/hasilpemeriksaanslitlamp/pages/upload'. $gambar_slitlamp->photo;
        // dd($get_gambar_slitlamp);
        $gambarPath = $gambar_slitlamp->photo ?? null;
        $get_gambar_slitlamp = null;
        if ($gambarPath) {
            $gambarClean = ltrim($gambarPath, '/');
            $baseUrl = rtrim(str_replace('simrs-rsba', '', config('app.url') ?: url('/')),'/');
            // If your app is on HTTPS and the target host supports HTTPS:
            $get_gambar_slitlamp = preg_replace('#^http://#i', 'https://', $baseUrl) . '/budiasih/hasilpemeriksaanslitlamp/' . $gambarClean;
        }
        // dd($get_gambar_slitlamp);

        // // test href link ambil gambar
        // $baseUrl = rtrim(str_replace('simrs-rsba', '', config('app.url') ?: url('/')),'/');
        // // If your app is on HTTPS and the target host supports HTTPS:
        // $getUrl = preg_replace('#^http://#i', 'https://', $baseUrl) . '/budiasih/' ;
        // dd($getUrl);

        return view('form/pemeriksaan_slitlamp', [
            'detailpasien' => $detailpasien,
            'pem_periksa' => $pem_periksa,
            'cekriwayat_slitlamp' => $cekriwayat_slitlamp,
            'no_rawat' => $no_rawat,
            'get_gambar_slitlamp' => $get_gambar_slitlamp,
            'gambarPath' => $gambarPath
        ]);
    }
    // public function slit_lamp_gambar($no_rawat){
    //     $getberkas = DB::table('hasil_pemeriksaan_slit_lamp_gambar')->select('hasil_pemeriksaan_slit_lamp_gambar.photo')->where('no_rawat', '=',$no_rawat)->first();

    //     if($getberkas->isNotEmpty()){
    //         foreach ($getberkas as $key => $value) {
    //             $getberkas[$key]->photo = str_replace("simrs-rsba", "", env('APP_URL')) .'budiasih\hasilpemeriksaanslitlamp\pages\upload'. $value->photo;
    //         }
    //     }
    //     return array($getberkas);
    // }

    public function oct(Request $request){
        // dd($request->all());
        // get session nama & kode poli
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');
        $cekriwayat_oct = 0;

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('hasil_pemeriksaan_oct')->where('no_rawat', '=', $no_rawat)->exists()) {
            $cekriwayat_oct = 1;
            $pem_periksa = DB::table('hasil_pemeriksaan_oct')->select('hasil_pemeriksaan_oct.*', 'pegawai.nama')->where('no_rawat', '=',$no_rawat)->leftjoin('pegawai', 'pegawai.nik', 'hasil_pemeriksaan_oct.kd_dokter')->first();
        } else {
            $pem_periksa = DB::table('hasil_pemeriksaan_oct')->first();
            foreach ($pem_periksa as $key => $value) {
                $pem_periksa->$key = "";
            }
            $pem_periksa->kd_dokter = $kd_dokter;
            $pem_periksa->nama = Auth::guard('pegawai')->user()->nama;
        }

        $gambar_oct = DB::table('hasil_pemeriksaan_oct_gambar')->select('photo')->where('no_rawat', $no_rawat)->first();
        // dd($gambar_oct);
        // $get_gambar_oct = str_replace("simrs-rsba", "", env('APP_URL')) .'budiasih/hasilpemeriksaanslitlamp/pages/upload'. $gambar_oct->photo;
        // dd($get_gambar_oct);
        $gambarPathOCT = $gambar_oct->photo ?? null;
        $get_gambar_oct = null;
        if ($gambarPathOCT) {
            $gambarCleanOCT = ltrim($gambarPathOCT, '/');
            $baseUrl = rtrim(str_replace('simrs-rsba', '', config('app.url') ?: url('/')),'/');
            // If your app is on HTTPS and the target host supports HTTPS:
            $get_gambar_oct = preg_replace('#^http://#i', 'https://', $baseUrl) . '/budiasih/hasilpemeriksaanoct/' . $gambarCleanOCT;
        }
        // dd($get_gambar_oct);

        return view('form/pemeriksaan_oct', [
            'detailpasien' => $detailpasien,
            'pem_periksa' => $pem_periksa,
            'cekriwayat_oct' => $cekriwayat_oct,
            'no_rawat' => $no_rawat,
            'get_gambar_oct' => $get_gambar_oct,
        ]);
    }

    public function operasi(Request $request){
        $kd_dokter = Session::get('username');
        $nmpoli = Session::get('nmpoli');

        $detailpasien = DB::table('reg_periksa as a')->select('b.nm_pasien', 'b.no_rkm_medis','a.no_rawat', 'b.umur')->join('pasien as b', 'a.no_rkm_medis','=', 'b.no_rkm_medis')->where('no_rawat', $request->no_rawat)->get();
        $no_rawat = $request->no_rawat;

        if (DB::table('operasi')->where('no_rawat', '=', $no_rawat)->exists()) {
            $pem_periksa = DB::table('operasi')->select('operasi.*')->where('no_rawat', '=',$no_rawat)->first();
            $lap_op = DB::table('laporan_operasi')->select('laporan_operasi.*')->where('no_rawat', '=',$no_rawat)->first();
        } else {
            $pem_periksa = DB::table('operasi')->first();
            foreach ($pem_periksa as $key => $value) {
                $pem_periksa->$key = "";
            }

            $lap_op = DB::table('laporan_operasi')->first();
            foreach ($lap_op as $key => $value) {
                $lap_op->$key = "";
            }
        }

        $dokter = DB::table('dokter as d')->select('d.kd_dokter', 'd.nm_dokter')->where('status', '1')->get();
        $dokterOperator = DB::table('dokter as d')->select('d.kd_dokter', 'd.nm_dokter')->where('status', '1')->whereIn('d.kd_dokter', ['0084', '0104', '0100'])->get();
        $dokterAnestesi = DB::table('dokter as d')->select('d.kd_dokter', 'd.nm_dokter')->where('status', '1')->whereIn('d.kd_dokter', ['0082', '0102'])->get();
        $perawat = DB::table('petugas as p')->select('p.nip', 'p.nama')->where('status', '1')->get();
        $perawatOperator = DB::table('petugas as p')->select('p.nip', 'p.nama')->where('status', '1')->whereIn('p.nip', ['146', '281', '419', '390', '332', '26442'])->get();
        $perawatAnestesi = DB::table('petugas as p')->select('p.nip', 'p.nama')->where('status', '1')->whereIn('p.nip', ['02.02.23.383', '332'])->get();
        $perawatBidan = DB::table('petugas as b')->select('b.nip', 'b.nama', 'b.kd_jbtn')->where('status', '1')->whereIn('b.kd_jbtn', ['J008'])->get();
        $paket_operasi = DB::table('paket_operasi')->where('status', '1')->orderby('nm_perawatan', 'ASC')->get();

        return view('form/pemeriksaanoperasi', [
            'detailpasien' => $detailpasien,
            'pem_periksa' => $pem_periksa,
            'dokter' => $dokter,
            'dokterOperator' => $dokterOperator,
            'dokterAnestesi' => $dokterAnestesi,
            'perawat' => $perawat,
            'perawatOperator' => $perawatOperator,
            'perawatAnestesi' => $perawatAnestesi,
            'perawatBidan' => $perawatBidan,
            'lap_op' => $lap_op,
            'paket_operasi' => $paket_operasi,
            'no_rawat' => $no_rawat
        ]);
    }

    public function ambil_gambar($hasil_pemeriksaan, Request $request) {
        // dd($hasil_pemeriksaan, $request->all());
        $cleanUrl_norawat = ltrim($request->noRawat, '/');
        $baseUrl = rtrim(str_replace('simrs-rsba', '', config('app.url') ?: url('/')),'/');
        // $getUrl = preg_replace('#^http://#i', 'https://', $baseUrl) . "/budiasih/{$hasil_pemeriksaan}/index.php?act=List&no_rawat=" . $cleanUrl_norawat;
        $getUrl = preg_replace('#^http://#i', 'https://', $baseUrl) . "/budiasih/{$hasil_pemeriksaan}/login.php?act=login&usere=budiasih&passwordte=budiasih1212&no_rawat=" . $cleanUrl_norawat;
        // dd($getUrl);
        return redirect()->away($getUrl);
    }

    public function antrian(Request $request) {
        // Validasi data yang dikirim via AJAX
        $request->validate([
            'nm_poli'   => 'required|string|max:100',
            'antrian'   => 'required|integer',
            'nm_dokter' => 'required|string|max:100',
            'nm_pasien' => 'required|string|max:100',
        ]);
        $hapusNamaPoli = "Poliklinik ";
        $teksBersih = str_replace($hapusNamaPoli, "",$request->nm_poli);
        try {
            // Menyimpan ke tabel antrianpoli2 menggunakan Query Builder Laravel
            DB::table('antripoli2')->delete();
            DB::table('antripoli2')->insert([
                'nm_poli'   => $teksBersih,
                'antrian'   => $request->antrian,
                'nm_dokter' => $request->nm_dokter,
                'nm_pasien' => $request->nm_pasien,
                // 'created_at' => now(), // Uncomment jika tabel Anda memiliki kolom timestamp
                // 'updated_at' => now(),
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Antrean berhasil disimpan!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function antrian_delete(Request $request) {
        try {
            // Menyimpan ke tabel antrianpoli2 menggunakan Query Builder Laravel
            DB::table('antripoli2')->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'berhasil dihapus!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function delete(Request $request)
    {
        if($request->niplama != Auth::guard('pegawai')->user()->nik){
            $request->session()->flash('error', "Data Tidak Dapat Dihapus, Dokter Penangung Jawab Tidak Sama");
            return redirect()->back();
        }
        if($request->tabel == 'DataPemeriksaanRawatJalan'){
            return $this->func_delete($request, 'pemeriksaan_ralan', "form-soap");
        }
        elseif($request->tabel == 'DataResumeMedisPasienRawatJalan'){
            return $this->func_delete($request, 'resume_pasien', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanParu'){
            return $this->func_delete($request, 'penilaian_medis_ralan_paru', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanBedah'){
            return $this->func_delete($request, 'penilaian_medis_ralan_bedah', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanObsgyn'){
            return $this->func_delete($request, 'penilaian_medis_ralan_kandungan', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanSyaraf'){
            return $this->func_delete($request, 'penilaian_medis_ralan_neurologi', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanAnak'){
            return $this->func_delete($request, 'penilaian_medis_ralan_anak', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanMata'){
            return $this->func_delete($request, 'penilaian_medis_ralan_mata', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanDalam'){
            return $this->func_delete($request, 'penilaian_medis_ralan_penyakit_dalam', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanJantung'){
            return $this->func_delete($request, 'penilaian_medis_ralan_jantung', "false");
        }
        elseif($request->tabel == 'PenilaianAwalMedisRawatJalanUmum'){
            return $this->func_delete($request, 'penilaian_medis_igd', "false");
        }
        elseif($request->tabel == 'HasilPemeriksaanEKG'){
            return $this->func_delete($request, 'hasil_pemeriksaan_ekg', "false");
        }
        elseif($request->tabel == 'HasilPemeriksaanUSG'){
            return $this->func_delete($request, 'hasil_pemeriksaan_usg', "false");
        }
        elseif($request->tabel == 'HasilPemeriksaanPersetujuan'){
            return $this->func_delete($request, 'persetujuan_penolakan_tindakan', "false");
        }
        elseif($request->tabel == 'HasilPemeriksaanSlitLamp'){
            return $this->func_delete($request, 'hasil_pemeriksaan_slit_lamp', "false");
        }
        elseif($request->tabel == 'HasilPemeriksaanOCT'){
            return $this->func_delete($request, 'hasil_pemeriksaan_oct', "false");
        }
        elseif($request->tabel == 'HasilPemeriksaanOperasi'){
            try{
                DB::table('operasi')->where([['no_rawat','=', $request->no_rawat], ['tgl_operasi', '=',$request->tanggal]])->delete();
                DB::table('laporan_operasi')->where([['no_rawat','=', $request->no_rawat], ['tanggal', '=',$request->tanggal]])->delete();

                $request->session()->flash('warning', 'Data Berhasil Dihapus');
                return redirect()->route('operasi', ['no_rawat' => $request->no_rawat]);
            } catch (\Exception $e){
                $request->session()->flash('error', 'Data Gagal Dihapus');
                return redirect()->back();
            }
        }
        elseif($request->tabel == 'PenangananDokter'){
            // return $this->func_delete($request, 'rawat_jl_dr', "form-penanganandokter");
            try{
                DB::table('rawat_jl_dr')->where([['no_rawat','=', $request->no_rawat], ['tgl_perawatan', '=',$request->tgl_perawatan_lama], ['jam_rawat', '=',$request->jam_rawat_lama], ['kd_jenis_prw', '=',$request->kd_jenis_prw]])->delete();

                $request->session()->flash('warning', 'Data Berhasil Dihapus');
                return redirect()->route('form-penanganandokter', ['no_rawat' => $request->no_rawat]);
            } catch (\Exception $e){
                $request->session()->flash('error', 'Data Gagal Dihapus');
                return redirect()->back();
            }
        }
        dd("dekarasi tabel belum ada");
    }

    private function func_delete(Request $request, $namatabel, $route)
    {
        // menghapus data dengan filter jam rawat atau tidak
        if($route != "false"){
            try{
                DB::table($namatabel)->where([['no_rawat','=', $request->no_rawat], ['tgl_perawatan', '=',$request->tgl_perawatan_lama], ['jam_rawat', '=',$request->jam_rawat_lama]])->delete();

                $request->session()->flash('warning', 'Data Berhasil Dihapus');
                return redirect()->route($route, ['no_rawat' => $request->no_rawat]);
            } catch (\Exception $e){
                $request->session()->flash('error', 'Data Gagal Dihapus');
                return redirect()->back();
            }
        }else{
            try{
                DB::table($namatabel)->where('no_rawat',$request->no_rawat)->delete();
                $request->session()->flash('warning', 'Data Berhasil Dihapus');
                return redirect()->back();
            } catch (\Exception $e){
                $request->session()->flash('error', 'Data Gagal Dihapus');
                return redirect()->back();
            }
        }
    }
}
