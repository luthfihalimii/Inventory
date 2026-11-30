@if($errors->any())
<div class="alert error" role="alert" aria-live="assertive">
    <strong><i class="fa-solid fa-triangle-exclamation"></i> Ada {{ $errors->count() }} hal yang perlu diperbaiki.</strong>
    <p style="margin:5px 0 0;font-size:12px">Periksa keterangan berikut, perbaiki data yang diminta, lalu kirim kembali formulir.</p>
    <ul class="error-list">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
