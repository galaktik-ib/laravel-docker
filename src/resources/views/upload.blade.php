<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Upload File Besar</title>
<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f0f2f5; padding:20px; color:#333; }
    .container { max-width:800px; margin:0 auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1);}
    h1 { text-align:center; margin-bottom:20px; color:#1a73e8;}
    .success-msg { color:#155724; background:#d4edda; border:1px solid #c3e6cb; padding:10px 15px; border-radius:5px; margin-bottom:15px; }
    .upload-box { display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;}
    input[type="file"] { flex:1; padding:8px; border-radius:5px; border:1px solid #ccc; }
    button.upload-btn { background:#1a73e8; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; transition:0.2s;}
    button.upload-btn:hover { background:#155ab6; }
    h2 { margin-top:30px; margin-bottom:10px; color:#1a73e8;}
    ul.file-list { list-style:none; }
    ul.file-list li { padding:10px 15px; margin-bottom:8px; background:#f8f9fa; border-radius:5px; display:flex; justify-content:space-between; align-items:center; }
    ul.file-list li a { text-decoration:none; color:#333; font-weight:500; }
    ul.file-list li a:hover { text-decoration:underline; color:#1a73e8; }
    ul.file-list li form button { background:#e53935; color:#fff; border:none; padding:6px 12px; border-radius:5px; cursor:pointer; transition:0.2s;}
    ul.file-list li form button:hover { background:#b71c1c; }
    /* progress bar */
    .progress-container { width:100%; background:#e0e0e0; border-radius:5px; margin-top:10px; height:20px; overflow:hidden; display:none; }
    .progress-bar { height:100%; width:0%; background:#1a73e8; text-align:center; color:#fff; line-height:20px; transition: width 0.2s; }
    @media (max-width:500px){ .upload-box { flex-direction:column; } input[type="file"], button.upload-btn { width:100%; } }
</style>
</head>
<body>

<div class="container">
    <h1>Upload File Besar</h1>

    @if(session('success'))
        <div class="success-msg">{{ session('success') }}</div>
    @endif

    <div class="upload-box">
        <input type="file" id="fileInput" />
        <button class="upload-btn" onclick="upload()">Upload</button>
    </div>

    <div class="progress-container" id="progressContainer">
        <div class="progress-bar" id="progressBar">0%</div>
    </div>

    <h2>Daftar File</h2>
    <ul class="file-list">
        @foreach($uploads as $file)
            <li>
                <a href="{{ asset('storage/uploads/'.$file->filename) }}" target="_blank">
                    {{ $file->original_name }} ({{ round($file->size / 1024 / 1024, 2) }} MB)
                </a>
                <form method="POST" action="{{ route('upload.destroy', $file->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin hapus file ini?')">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>

<script>
async function upload() {
    const fileInput = document.getElementById('fileInput');
    const file = fileInput.files[0];
    if(!file){
        alert('Silakan pilih file terlebih dahulu!');
        return;
    }

    const progressContainer = document.getElementById('progressContainer');
    const progressBar = document.getElementById('progressBar');
    progressContainer.style.display = 'block';
    progressBar.style.width = '0%';
    progressBar.textContent = '0%';

    const chunkSize = 5 * 1024 * 1024; // 5MB
    const totalChunks = Math.ceil(file.size / chunkSize);
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    for (let i = 0; i < totalChunks; i++) {
        const start = i * chunkSize;
        const end = Math.min(start + chunkSize, file.size);
        const chunk = file.slice(start, end);

        const formData = new FormData();
        formData.append('file', chunk);
        formData.append('originalName', file.name);
        formData.append('chunkIndex', i);
        formData.append('totalChunks', totalChunks);

        await fetch('/upload', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': token
            }
        });

        const percent = Math.round(((i+1)/totalChunks)*100);
        progressBar.style.width = percent + '%';
        progressBar.textContent = percent + '%';
    }

    alert('Upload selesai!');
    window.location.reload();
}

</script>

</body>
</html>
