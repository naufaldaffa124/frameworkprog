@extends('admin.dashboard')

@section('content')
<div style="padding: 20px;">
    <h2>Edit Kategori</h2>
    
    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px;">
        {{-- PERBAIKAN: admin.categories.update --}}
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Nama Kategori</label>
                <input type="text" name="name" value="{{ $category->name }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                @error('name')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>
            <div>
                <button type="submit" style="background: #3498db; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">Update</button>
                {{-- PERBAIKAN: admin.categories.index --}}
                <a href="{{ route('admin.categories.index') }}" style="background: #7f8c8d; color: white; padding: 10px 25px; text-decoration: none; border-radius: 5px; margin-left: 10px;">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection