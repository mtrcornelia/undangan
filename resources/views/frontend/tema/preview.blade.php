{{-- resources/views/pelanggan/preview.blade.php --}}
@if ($pelanggan->tema && $pelanggan->tema->link)
    {{-- Load link sesuai tema yang dipilih --}}
    @include('frontend.tema.' . $pelanggan->tema->link, ['pelanggan' => $pelanggan])
@else
    <div class="text-center p-10">
        <h2 class="text-xl font-bold">Tema belum dipilih</h2>
        <p>Silakan pilih tema undangan terlebih dahulu.</p>
    </div>
@endif
