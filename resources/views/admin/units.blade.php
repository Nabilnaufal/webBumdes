@extends('layouts.admin')

@section('title', 'Unit Desa — Admin')
@section('active', 'units')

@section('topbar')
<header class="admin-topbar"><a href="{{ route('admin.dashboard') }}">← Dashboard</a><strong>Unit Desa</strong></header>
@endsection

@section('content')
<div class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]"><div><div class="kicker">Kelembagaan</div><h1>Unit Desa</h1></div><a class="btn" href="{{ route('admin.units.create') }}">+ Tambah Unit</a></div><div class="card card-body p-[var(--panel-padding)]"><div class="table-wrap overflow-auto"><table class="table"><thead><tr><th>Nama unit</th><th>Ketua</th><th>Program</th><th>Aksi</th></tr></thead><tbody><tr><td>BUMDes Sukamaju</td><td>Rizal Hidayat</td><td>12 program</td><td><a href="{{ route('admin.units.create') }}">Edit</a> · <a href="#">Hapus</a></td></tr><tr><td>PKK Desa</td><td>Sari Wulandari</td><td>8 program</td><td><a href="{{ route('admin.units.create') }}">Edit</a> · <a href="#">Hapus</a></td></tr></tbody></table></div></div>
@endsection
