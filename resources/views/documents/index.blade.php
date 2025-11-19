@extends('layouts.app')

@section('content')
<style>
    .document-header {
        background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(220, 38, 38, 0.2);
    }
    
    .document-header h3 {
        color: white;
        font-weight: 700;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .search-container {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
        border: 2px solid #fef3c7;
    }
    
    .search-input {
        border: 2px solid #fbbf24;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.25);
        outline: none;
    }
    
    .category-select {
        border: 2px solid #fbbf24;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: white;
    }
    
    .category-select:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.25);
        outline: none;
    }
    
    .btn-search {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        border: none;
        border-radius: 10px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
    }
    
    .btn-search:hover {
        background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        color: white;
    }
    
    .alert-success {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 2px solid #f59e0b;
        border-radius: 10px;
        padding: 1rem 1.5rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }
    
    .alert-success p {
        margin: 0;
        color: #15803d;
        font-weight: 600;
    }
    
    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border: 2px solid #fee2e2;
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table thead {
        background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
    }
    
    .table thead th {
        color: rgba(0,0,0,8);
        font-weight: 600;
        border: none;
        padding: 1rem;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
    }
    
    .table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #fee2e2;
    }
    
    .table tbody tr:hover {
        background: linear-gradient(135deg, #fef2f2 0%, #fef3c7 100%);
        transform: scale(1.01);
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.1);
    }
    
    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        color: #374151;
        font-weight: 500;
    }
    
    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        background: linear-gradient(135deg, #fef3c7 0%, #fee2e2 100%);
        border: 2px solid #fbbf24;
        color: #92400e;
    }
    
    .btn-view {
        background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        margin-right: 8px;
        box-shadow: 0 2px 10px rgba(245, 158, 11, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-view:hover {
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        color: white;
    }
    
    .btn-download {
        background: linear-gradient(135deg, #0fbc26 0%, #07d738 100%);
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(11, 161, 23, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-download:hover {
        background: linear-gradient(135deg, #11c20b 0%, #11ca2a 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(22, 171, 54, 0.4);
        color: white;
    }

    .btn-delete {
    background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%);
    border: none;
    border-radius: 8px;
    padding: 8px 16px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(127, 29, 29, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
}

.btn-delete:hover {
    background: linear-gradient(135deg, #991b1b 0%, #b91c1c 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(127, 29, 29, 0.4);
    color: white;
}

.btn-delete:active {
    transform: translateY(0);
}

.action-buttons form {
    display: inline;
    margin: 0;
}
    
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .pagination {
        margin-top: 2rem;
        justify-content: center;
    }
    
    .page-link {
        color: #dc2626;
        border: 2px solid #fbbf24;
        border-radius: 8px;
        margin: 0 5px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .page-link:hover {
        background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
        color: white;
        border-color: #dc2626;
    }
    
    .page-item.active .page-link {
        background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
        border-color: #dc2626;
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6b7280;
    }
    
    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }
    
    .empty-state h5 {
        color: #374151;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .empty-state p {
        color: #6b7280;
        margin: 0;
    }
    
    @media (max-width: 768px) {
        .document-header {
            padding: 1.5rem;
        }
        
        .search-container {
            padding: 1.5rem;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-view,
        .btn-download {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="document-header">
    <h3>📁 Daftar Dokumen</h3>
</div>

<div class="search-container">
    <form method="GET" action="{{ route('documents.index') }}" class="row g-3">
        <div class="col-md-5">
            <input type="text" name="keyword" class="form-control search-input" placeholder="🔍 Cari nama file atau dokumen..." value="{{ request('keyword') }}">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select category-select">
                <option value="">📂 Semua Jenis</option>
                <option value="surat_masuk" {{ request('category') == 'surat_masuk' ? 'selected' : '' }}>📩 Surat Masuk</option>
                <option value="surat_keluar" {{ request('category') == 'surat_keluar' ? 'selected' : '' }}>📤 Surat Keluar</option>
                <option value="nota_dinas" {{ request('category') == 'nota_dinas' ? 'selected' : '' }}>🗂️ Nota Dinas</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-search w-100">🔍 Cari Dokumen</button>
        </div>
    </form>
</div>

@if(session('success'))
<div class="alert alert-success">
    <span style="font-size: 1.5rem;">✓</span>
    <p>{{ session('success') }}</p>
</div>
@endif

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th width="35%">Nama File</th>
                <th width="15%">Tanggal Upload</th>
                <th width="18%">Kategori</th>
                <th width="32%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $doc)
            <tr>
                <td>
                    <strong>📄 {{ $doc->original_name }}</strong>
                </td>
                <td>{{ optional ($doc->created_at)->format('d M Y H:i') }}</td>
                <td>
                    <span class="category-badge">
                        @if($doc->category == 'surat_masuk')
                            📩 Surat Masuk
                        @elseif($doc->category == 'surat_keluar')
                            📤 Surat Keluar
                        @elseif($doc->category == 'nota_dinas')
                            🗂️ Nota Dinas
                        @else
                            📋 Lainnya
                        @endif
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('documents.preview', $doc->id) }}" target="_blank" class="btn btn-sm btn-view">
                            <span>👁️</span>
                            <span>Lihat</span>
                        </a>
                        <a href="{{ route('documents.download', $doc->id) }}" class="btn btn-sm btn-download">
                            <span>⬇️</span>
                            <span>Download</span>
                        </a>
                        <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus file ini?')">
                            @csrf
                            @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-delete">
                                    <span>🗑️</span>
                                    <span>Hapus</span>
                                </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="empty-state">
                    <div>
                        <div class="empty-state-icon">📭</div>
                        <h5>Tidak ada dokumen ditemukan</h5>
                        <p>Silakan upload dokumen atau coba kata kunci pencarian lain</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $documents->links() }}
</div>
@endsection