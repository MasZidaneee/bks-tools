@extends('layouts.app')

@section('content')
<style>
    /* Styling Dasar Dropzone */
    .dropzone-area {
        border: 2px dashed #c7c7c7;
        border-radius: 14px;
        padding: 32px;
        text-align: center;
        transition: .25s;
        background: #fafafa;
        position: relative;
    }
    .dropzone-area.dragover {
        border-color: #4F46E5;
        background: #eef0ff;
    }
    
    @keyframes pulse-progress {
        0% { opacity: 0.5; }
        50% { opacity: 1; }
        100% { opacity: 0.5; }
    }
    .progress-loading #progressFill {
        animation: pulse-progress 1.5s infinite;
    }
</style>

<div class="max-w-3xl mx-auto">
    <div class="bg-white p-6 rounded-xl shadow-2xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3">Upload & Proses Dokumen</h2>

        <form id="uploadForm" enctype="multipart/form-data" class="mb-4">
            @csrf
            
            <div class="dropzone-area mb-4 hover:border-indigo-500 transition duration-150" id="dropzoneContainer">
                <div id="dropzoneDefault">
                    <div class="flex justify-center mb-3">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                    </div>
                    <p class="text-lg font-medium text-gray-700" id="dropzoneText">
                        Drag & drop PDF di sini
                    </p>
                    <p class="text-sm text-gray-500 mt-1">atau klik untuk memilih file (Maks 60MB)</p>
                    
                    <div class="mt-4">
                        <span class="px-4 py-2 bg-indigo-600 text-white rounded-lg inline-block hover:bg-indigo-700 transition pointer-events-none">
                            Pilih File
                        </span>
                    </div>
                </div>

                <div id="dropzoneFileSelected" class="hidden flex items-center justify-between p-4 bg-gray-50 border border-gray-200 rounded-xl max-w-xl mx-auto relative z-20">
                    <div class="flex items-center space-x-3 truncate">
                        <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"></path>
                        </svg>
                        <div class="text-left truncate">
                            <p class="text-sm font-semibold text-gray-800 truncate" id="selectedFileName"></p>
                            <p class="text-xs text-gray-400">File PDF siap diproses</p>
                        </div>
                    </div>
                    <button type="button" id="btnRemoveFile" class="text-gray-400 hover:text-red-500 p-1 rounded-full hover:bg-gray-200 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <label for="fileInput" id="dropzoneLabel" class="absolute inset-0 w-full h-full cursor-pointer z-10"></label>
            </div>
            
            <input type="file" id="fileInput" name="pdf" hidden accept="application/pdf">
        </form>

        <button id="btnStart"
            class="w-full py-3 bg-gray-400 text-white font-semibold rounded-lg disabled:cursor-not-allowed mb-4 transition-all duration-200" disabled>
            Mulai Proses
        </button>

        <div id="statusBox" class="hidden border border-gray-200 rounded-lg p-4">
            <p id="estimatedTime" class="text-sm text-gray-500 mb-2">
                ⏳ Proses ini **sinkron**. Dokumen besar mungkin memakan waktu 30-90 detik. Harap tunggu.
            </p>
            
            <div class="flex items-center justify-between mb-1">
                <span class="text-gray-600">Status:</span>
                <span id="statusText" class="font-semibold text-indigo-600">Menunggu...</span>
            </div>

            <div id="progressBarContainer" class="w-full bg-gray-200 rounded h-3 overflow-hidden">
                <div id="progressFill" class="h-3 bg-indigo-600 w-0 transition-all duration-300"></div>
            </div>
        </div>

        <div id="resultArea" class="mt-6"></div>
        
        <div id="errorArea" class="mt-4 hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
             <strong class="font-bold">Gagal!</strong>
             <span class="block sm:inline" id="errorMessage">Terjadi kesalahan, periksa file log Laravel.</span>
        </div>
        
    </div>
</div>

<script>
let file = null;
const dropzoneContainer = document.getElementById("dropzoneContainer");
const dropzoneLabel = document.getElementById("dropzoneLabel");
const fileInput = document.getElementById("fileInput");
const btnStart = document.getElementById("btnStart");
const statusBox = document.getElementById("statusBox");
const statusText = document.getElementById("statusText");
const progressFill = document.getElementById("progressFill");
const resultArea = document.getElementById("resultArea");
const errorArea = document.getElementById("errorArea");
const errorMessage = document.getElementById("errorMessage");
const progressBarContainer = document.getElementById("progressBarContainer");
const uploadForm = document.getElementById("uploadForm");

// Definisi Element UI Baru
const dropzoneDefault = document.getElementById("dropzoneDefault");
const dropzoneFileSelected = document.getElementById("dropzoneFileSelected");
const selectedFileName = document.getElementById("selectedFileName");
const btnRemoveFile = document.getElementById("btnRemoveFile");

function resetStatus() {
    statusBox.classList.add("hidden");
    errorArea.classList.add("hidden");
    resultArea.innerHTML = '';
    progressBarContainer.classList.remove("progress-loading");
    progressFill.style.width = "0%";
}

function updateFileDisplay(fileName) {
    dropzoneDefault.classList.add("hidden");
    dropzoneFileSelected.classList.remove("hidden");
    
    dropzoneLabel.classList.add("hidden");
    
    selectedFileName.textContent = fileName;
    
    btnStart.disabled = false;
    btnStart.classList.remove("bg-gray-400");
    btnStart.classList.add("bg-indigo-600", "hover:bg-indigo-700", "shadow-md");
    
    resetStatus();
}


dropzoneLabel.addEventListener("dragover", (e) => {
    e.preventDefault();
    dropzoneContainer.classList.add("dragover");
});

dropzoneLabel.addEventListener("dragleave", () => dropzoneContainer.classList.remove("dragover"));

dropzoneLabel.addEventListener("drop", (e) => {
    e.preventDefault();
    dropzoneContainer.classList.remove("dragover");
    if (e.dataTransfer.files.length > 0) {
        file = e.dataTransfer.files[0];
        fileInput.files = e.dataTransfer.files; 
        updateFileDisplay(file.name);
    }
});

fileInput.addEventListener("change", () => {
    if (fileInput.files.length > 0) {
        file = fileInput.files[0];
        updateFileDisplay(file.name);
    }
});

btnRemoveFile.addEventListener("click", (e) => {
    e.preventDefault();
    e.stopPropagation();
    
    file = null;
    fileInput.value = ""; 
    
    dropzoneDefault.classList.remove("hidden");
    dropzoneFileSelected.classList.add("hidden");
    
    dropzoneLabel.classList.remove("hidden");

    btnStart.disabled = true;
    btnStart.classList.add("bg-gray-400");
    btnStart.classList.remove("bg-indigo-600", "hover:bg-indigo-700", "shadow-md");
    
    resetStatus();
});


btnStart.addEventListener("click", () => {
    if (!file) return;

    resetStatus();
    
    const fd = new FormData(uploadForm); 

    btnStart.disabled = true;
    btnStart.classList.add("bg-gray-400");
    btnStart.classList.remove("bg-indigo-600", "hover:bg-indigo-700", "shadow-md");
    
    statusBox.classList.remove("hidden");
    
    progressBarContainer.classList.add("progress-loading"); 
    progressFill.style.width = "5%"; 
    statusText.textContent = "Mengupload...";

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "{{ route('ocr.detect') }}", true);

    xhr.upload.onprogress = (evt) => {
        if (evt.lengthComputable) {
            let uploadProgress = Math.min(10, Math.round(evt.loaded / evt.total * 10)); 
            progressFill.style.width = uploadProgress + "%";
            statusText.textContent = `Mengupload (${uploadProgress}%)...`;
        }
    };
    
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 3 && xhr.status === 200) { 
             statusText.textContent = "Memproses dokumen (OCR, Split, Enkripsi)...";
             progressFill.style.width = "40%"; 
        }

        if (xhr.readyState === 4) {
            btnStart.disabled = false;
            btnStart.classList.remove("bg-gray-400");
            btnStart.classList.add("bg-indigo-600", "hover:bg-indigo-700", "shadow-md");
            
            progressBarContainer.classList.remove("progress-loading");
            
            if (xhr.status === 200) {
                const res = JSON.parse(xhr.responseText);
                statusText.textContent = "Selesai ✓";
                progressFill.style.width = "100%";

                let html = `<div class='mt-4'><h3 class='font-semibold mb-2 text-green-600'>✅ Pemrosesan Selesai:</h3><div class='space-y-2'>`;

                if (res.download_links?.length) {
                    res.download_links.forEach(link => {
                        const parts = link.split("/");
                        const rawFilename = parts[parts.length - 1];
                        
                        let prettyName = rawFilename
                            .replace(".aes", "")
                            .replace(".pdf", "")
                            .replace("IA_Form_", "Dokumen IA (Hal. ")
                            .replace("Laporan_Form_", "Laporan Pelaksanaan (Hal. ")
                            .replace("_to_", "-") + ")";

                        let btnColor = rawFilename.includes("IA") ? "bg-indigo-600 hover:bg-indigo-700" : "bg-emerald-600 hover:bg-emerald-700";

                        html += `
                            <a href="${link}"
                            class="inline-flex items-center justify-center w-full py-2 px-3 ${btnColor} text-white rounded-lg text-center transition shadow-sm mb-2 font-medium">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Unduh ${prettyName}
                            </a>
                        `;
                    });
                } else {
                    html += `<div class="text-gray-600">Tidak ada file terdeteksi.</div>`;
                }

                html += `</div></div>`;
                resultArea.innerHTML = html;
                
            } else {
                statusText.textContent = "Error!";
                progressFill.style.width = "100%";
                errorArea.classList.remove("hidden");
                
                try {
                    const errorRes = JSON.parse(xhr.responseText);
                    errorMessage.textContent = errorRes.error || 'Terjadi kesalahan tidak dikenal di server.';
                } catch (e) {
                     errorMessage.textContent = 'Terjadi kesalahan fatal. Cek file log Laravel.';
                }
            }
        }
    };

    xhr.send(fd);
    statusText.textContent = "Memproses dokumen...";
}); 


btnStart.disabled = true;
btnStart.classList.add("bg-gray-400");
</script>
@endsection