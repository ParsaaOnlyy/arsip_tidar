@extends('layouts.app')

@section('content')
<style>
    .upload-header {
        background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(220, 38, 38, 0.2);
        text-align: center;
    }
    
    .upload-header h3 {
        color: white;
        font-weight: 700;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        font-size: 1.8rem;
    }
    
    .upload-header p {
        color: #fef3c7;
        margin: 0.5rem 0 0 0;
        font-size: 1.1rem;
    }
    
    .upload-container {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        border: 3px solid #fef3c7;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .category-section {
        margin-bottom: 2rem;
    }
    
    .category-label {
        font-size: 1.1rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .category-select {
        border: 2px solid #fbbf24;
        border-radius: 12px;
        padding: 12px 20px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        font-weight: 600;
        color: #374151;
    }
    
    .category-select:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.25);
        outline: none;
    }
    
    .category-select option {
        padding: 10px;
    }
    
    .upload-zone {
        border: 3px dashed #fbbf24;
        border-radius: 15px;
        padding: 3rem 2rem;
        text-align: center;
        background: linear-gradient(135deg, #fef3c7 0%, #fef2f2 100%);
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    
    .upload-zone:hover {
        border-color: #dc2626;
        background: linear-gradient(135deg, #fef2f2 0%, #fef3c7 100%);
        transform: scale(1.02);
        box-shadow: 0 8px 25px rgba(220, 38, 38, 0.15);
    }
    
    .upload-zone.dragover {
        border-color: #dc2626;
        background: linear-gradient(135deg, #fee2e2 0%, #fef3c7 100%);
        transform: scale(1.05);
    }
    
    .upload-icon {
        font-size: 4rem;
        color: #f59e0b;
        margin-bottom: 1rem;
        animation: bounce 2s infinite;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-15px);
        }
        60% {
            transform: translateY(-7px);
        }
    }
    
    .upload-text {
        color: #374151;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .upload-subtext {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 1rem;
    }
    
    .upload-hint {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 2px solid #f59e0b;
        border-radius: 10px;
        padding: 1rem;
        margin-top: 1rem;
        color: #92400e;
        font-weight: 500;
        font-size: 0.9rem;
    }
    
    .file-input {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }
    
    .btn-upload {
        background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
        border: none;
        border-radius: 12px;
        padding: 15px 40px;
        font-weight: 700;
        color: white;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.3);
        margin-top: 2rem;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .btn-upload:hover:not(:disabled) {
        background: linear-gradient(135deg, #b91c1c 0%, #d97706 100%);
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(220, 38, 38, 0.4);
    }
    
    .btn-upload:disabled {
        background: linear-gradient(135deg, #d1d5db 0%, #9ca3af 100%);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
        opacity: 0.6;
    }
    
    .selected-files {
        margin-top: 2rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, #fef2f2 0%, #fef3c7 100%);
        border-radius: 12px;
        border: 2px solid #fbbf24;
    }
    
    .selected-files-title {
        color: #dc2626;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .file-item {
        background: white;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 2px solid #fee2e2;
        transition: all 0.3s ease;
    }
    
    .file-item:last-child {
        margin-bottom: 0;
    }
    
    .file-item:hover {
        border-color: #fbbf24;
        transform: translateX(5px);
        box-shadow: 0 2px 10px rgba(220, 38, 38, 0.1);
    }
    
    .file-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
        min-width: 0;
    }
    
    .file-icon {
        font-size: 1.5rem;
        color: #f59e0b;
        flex-shrink: 0;
    }
    
    .file-details {
        min-width: 0;
        flex: 1;
    }
    
    .file-name {
        font-weight: 600;
        color: #374151;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .file-size {
        color: #6b7280;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
    
    .remove-file {
        background: #fee2e2;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dc2626;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: bold;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    
    .remove-file:hover {
        background: #dc2626;
        color: white;
        transform: rotate(90deg) scale(1.1);
    }
    
    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .feature-card {
        background: linear-gradient(135deg, #fef3c7 0%, #fee2e2 100%);
        padding: 1.5rem;
        border-radius: 12px;
        text-align: center;
        border: 2px solid #fbbf24;
        transition: all 0.3s ease;
    }
    
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(220, 38, 38, 0.15);
    }
    
    .feature-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }
    
    .feature-title {
        font-weight: 700;
        color: #dc2626;
        margin-bottom: 0.25rem;
        font-size: 1rem;
    }
    
    .feature-desc {
        font-size: 0.85rem;
        color: #6b7280;
        margin: 0;
    }
    
    .form-section-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent 0%, #fbbf24 50%, transparent 100%);
        margin: 2rem 0;
    }
    
    @media (max-width: 768px) {
        .upload-container {
            padding: 2rem 1.5rem;
        }
        
        .upload-zone {
            padding: 2rem 1rem;
        }
        
        .upload-icon {
            font-size: 3rem;
        }
        
        .features {
            grid-template-columns: 1fr;
        }
        
        .file-name {
            font-size: 0.9rem;
        }
    }
</style>

<div class="upload-header">
    <h3>📤 Upload Dokumen</h3>
    <p>Upload banyak dokumen sekaligus dengan mudah</p>
</div>

<div class="upload-container">
    <form action="{{ route('documents.upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
        @csrf

        <div class="category-section">
            <label for="category" class="category-label">
                <span>📂</span>
                <span>Pilih Jenis Dokumen</span>
            </label>
            <select name="category" id="category" class="form-select category-select" required>
                <option value="">-- Pilih Jenis Dokumen --</option>
                <option value="surat_masuk">📩 Surat Masuk</option>
                <option value="surat_keluar">📤 Surat Keluar</option>
                <option value="nota_dinas">🗂️ Nota Dinas</option>
            </select>
        </div>

        <div class="form-section-divider"></div>

        <div class="upload-zone" id="dropZone">
            <div class="upload-icon">📁</div>
            <div class="upload-text">Klik atau Drag & Drop File Disini</div>
            <div class="upload-subtext">Pilih satu atau lebih file untuk diupload</div>
            <input type="file" name="files[]" class="file-input" id="fileInput" multiple required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.jpeg,.png">
            
            <div class="upload-hint">
                💡 <strong>Tips:</strong> Anda bisa memilih beberapa file sekaligus dengan menekan Ctrl (Windows) atau Cmd (Mac) saat memilih file
            </div>
        </div>

        <div id="selectedFiles" class="selected-files" style="display: none;">
            <div class="selected-files-title">
                <span>📋</span>
                <span>File yang Dipilih (<span id="fileCount">0</span>)</span>
            </div>
            <div id="fileList"></div>
        </div>

        <button type="submit" class="btn btn-upload" id="uploadBtn" disabled>
            <span>🚀</span>
            <span>Upload Semua File</span>
        </button>
    </form>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <div class="feature-title">Upload Cepat</div>
            <div class="feature-desc">Upload banyak file sekaligus</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔒</div>
            <div class="feature-title">Aman</div>
            <div class="feature-desc">File tersimpan dengan aman</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📂</div>
            <div class="feature-title">Multi Format</div>
            <div class="feature-desc">Mendukung berbagai jenis file</div>
        </div>
    </div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const selectedFilesDiv = document.getElementById('selectedFiles');
    const fileList = document.getElementById('fileList');
    const fileCount = document.getElementById('fileCount');
    const uploadBtn = document.getElementById('uploadBtn');
    const categorySelect = document.getElementById('category');
    let selectedFiles = [];

    // Check if category is selected before enabling upload
    function checkUploadReady() {
        const hasFiles = selectedFiles.length > 0;
        const hasCategory = categorySelect.value !== '';
        uploadBtn.disabled = !(hasFiles && hasCategory);
    }

    categorySelect.addEventListener('change', checkUploadReady);

    // Drag & Drop functionality
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
        dropZone.classList.add('dragover');
    }

    function unhighlight() {
        dropZone.classList.remove('dragover');
    }

    dropZone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        handleFiles(files);
    }

    fileInput.addEventListener('change', function() {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        selectedFiles = Array.from(files);
        displayFiles();
        checkUploadReady();
    }

    function displayFiles() {
        if (selectedFiles.length === 0) {
            selectedFilesDiv.style.display = 'none';
            return;
        }

        selectedFilesDiv.style.display = 'block';
        fileCount.textContent = selectedFiles.length;
        fileList.innerHTML = '';

        selectedFiles.forEach((file, index) => {
            const fileItem = document.createElement('div');
            fileItem.className = 'file-item';
            
            const fileInfo = document.createElement('div');
            fileInfo.className = 'file-info';
            
            const icon = getFileIcon(file.name);
            fileInfo.innerHTML = `
                <span class="file-icon">${icon}</span>
                <div class="file-details">
                    <div class="file-name" title="${file.name}">${file.name}</div>
                    <div class="file-size">${formatFileSize(file.size)}</div>
                </div>
            `;
            
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'remove-file';
            removeBtn.innerHTML = '×';
            removeBtn.onclick = () => removeFile(index);
            removeBtn.title = 'Hapus file';
            
            fileItem.appendChild(fileInfo);
            fileItem.appendChild(removeBtn);
            fileList.appendChild(fileItem);
        });
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        
        // Update file input
        const dt = new DataTransfer();
        selectedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
        
        displayFiles();
        checkUploadReady();
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    function getFileIcon(filename) {
        const ext = filename.split('.').pop().toLowerCase();
        const icons = {
            'pdf': '📕',
            'doc': '📘',
            'docx': '📘',
            'xls': '📗',
            'xlsx': '📗',
            'ppt': '📙',
            'pptx': '📙',
            'txt': '📄',
            'jpg': '🖼️',
            'jpeg': '🖼️',
            'png': '🖼️'
        };
        return icons[ext] || '📎';
    }
</script>
@endsection