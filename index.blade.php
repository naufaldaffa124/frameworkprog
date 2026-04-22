@extends('admin.dashboard')

@section('content')
<div style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
        <h2>Daftar Kategori</h2>
        {{-- PERBAIKAN: admin.categories.create --}}
        <a href="{{ route('admin.categories.create') }}" style="background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background: #2c3e50; color: white;">
                <th style="padding: 15px;">No</th>
                <th style="padding: 15px;">Nama Kategori</th>
                <th style="padding: 15px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $index => $category)
            <tr style="border-bottom: 1px solid #e0e0e0;">
                <td style="padding: 15px;">{{ $index + 1 }}</td>
                <td style="padding: 15px;">{{ $category->name }}</td>
                <td style="padding: 15px;">
                    {{-- PERBAIKAN: admin.categories.edit --}}
                    <a href="{{ route('admin.categories.edit', $category->id) }}" style="background: #f39c12; color: white; padding: 5px 15px; text-decoration: none; border-radius: 3px; margin-right: 5px;">Edit</a>
                    
                    {{-- PERBAIKAN: admin.categories.destroy --}}
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus kategori ini?')" style="background: #e74c3c; color: white; padding: 5px 15px; border: none; border-radius: 3px; cursor: pointer;">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="padding: 30px; text-align: center; color: #7f8c8d;">Belum ada kategori.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection