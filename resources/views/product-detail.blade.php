@extends('layouts.public')

@section('title', 'Kopi Arabika Gayo — Produk Desa')
@section('active', 'umkm')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]"><a href="{{ route('umkm.show', 'kopi-lereng-sukamaju') }}">Kopi Lereng Sukamaju</a> / Kopi Arabika Gayo</div><section class="section py-24 max-[640px]:py-[52px]"><div class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-[22px] min-[641px]:gap-[30px]"><div><div class="photo" data-aos="zoom-in"><img src="https://placehold.co/1000x780/d9ead5/1b4332?text=Kopi+Arabika+Gayo" alt="Kopi Arabika Gayo"></div><div data-aos="fade-up" class="gallery mt-[18px]"><figure><img data-gallery-image src="https://placehold.co/600x480/cde1ce/1b4332?text=Panen" alt="Panen kopi"></figure><figure><img data-gallery-image src="https://placehold.co/600x620/e4f3e5/1b4332?text=Roasting" alt="Proses roasting"></figure></div></div><aside data-aos="fade-left" class="sidebar sticky top-28 self-start max-[960px]:static"><span class="badge">Minuman</span><h1 class="mt-[16px]">Kopi Arabika Gayo</h1><p class="price !text-[1.8rem] mt-[18px]">Rp85.000</p><p class="mt-[18px]">Biji kopi arabika pilihan dengan rasa citrus, floral, dan aftertaste cokelat.</p><div data-aos="fade-up" class="card card-body mt-[24px] p-[var(--panel-padding)]"><h3>Diproduksi oleh</h3><p class="mt-[8px]">Kopi Lereng Sukamaju</p><a class="btn mt-[18px]" href="https://wa.me/628123456789" target="_blank" rel="noreferrer">Pesan via WhatsApp</a></div></aside></div></section>
@endsection

@push('modals')
<div id="lightbox" class="modal" aria-hidden="true"><div class="modal-card"><button class="close" data-modal-close aria-label="Tutup">×</button><img id="lightbox-image" src="" alt=""></div></div>
@endpush
