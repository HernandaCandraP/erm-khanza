
<div class="col-sm-2 pt-2">
  <a href="{{ route('form-awalmedis'. strtolower(Session::get('nm_sps')), ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/awalmedis'. strtolower(Session::get('nm_sps'))) ? 'active' : '' }}">
    Penilaian Awal Medis
    @if(Session::get('nm_sps') == "-")
      IGD
    @else
      {{ Session::get('nm_sps')}}
    @endif
  </a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('form-soap', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/soap') ? 'active' : '' }}">SOAP</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('form-resume', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/resume') ? 'active' : '' }}">Resume</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('ekg', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/ekg') ? 'active' : '' }}">EKG / CTG</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('persetujuan', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/persetujuan') ? 'active' : '' }}">Persetujuan</a>
</div>

@if(Session::get('username') == '0058' || Session::get('username') == '0092' || Session::get('username') == '0084')         
  <div class="col-sm-2 pt-2">
    <a href="{{ route('operasi', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/operasi') ? 'active' : '' }}">Laporan Operasi</a>
  </div>  
@endif
@if(Session::get('username') == '0092')         
  <div class="col-sm-2 pt-2">
    <a href="{{ route('slit-lamp', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/slit_lamp') ? 'active' : '' }}">Pemeriksaan Slit Lamp</a>
  </div>
  <div class="col-sm-2 pt-2">
    <a href="{{ route('oct', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/oct') ? 'active' : '' }}">Pemeriksaan OCT</a>
  </div>  
@endif
@if(Session::get('username') == '0100')         
  <div class="col-sm-2 pt-2">
    <a href="{{ route('usg', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/usg') ? 'active' : '' }}">USG</a>
  </div> 
@endif
{{-- <div class="col-sm-2 pt-2">
  <a href="{{ route('form-resumegabung', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/resumegabung') ? 'active' : '' }}">Resume Rawat Gabung</a>
</div> --}}
{{-- <div class="col-sm-2 pt-2">
  <a href="{{ route('form-permintaanlab', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/permintaanlab') ? 'active' : '' }}">Permintaan Lab</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('form-permintaanrad', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/permintaanrad') ? 'active' : '' }}">Permintaan Rad</a>
</div> --}}
{{-- <div class="col-sm-2 pt-2">
  <a href="{{ route('form-penanganandokter', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/penanganandokter') ? 'active' : '' }}">Penanganan Dokter</a>
</div> --}}
{{-- <div class="col-sm-2 pt-2">
  <a href="{{ route('form-resep', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('form/resep') ? 'active' : '' }}">Resep Dokter</a>
</div> --}}
{{-- <div class="col-sm-2 pt-2">
  <a href="{{ route('form-diagnosa', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info">Diagnosa</a>
</div> --}}
