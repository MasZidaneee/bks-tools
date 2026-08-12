<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Split PDF Otomatis IA/Laporan</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

    <style>
        .dz-message { font-size: 18px; color: #555; }
        .dz-preview { display: none; }
    </style>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen p-6">

<div x-data="pdfSplitter()" class="bg-white shadow-lg rounded-lg p-6 w-full max-w-xl text-center space-y-4">

    <h2 class="text-2xl font-bold mb-2">Split PDF Otomatis IA/Laporan</h2>

    <button
        id="scanBtn"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded"
        @click="scanFile"
        :disabled="loading"
        x-text="loading ? '⏳ Memindai...' : '🔍 Scan & Split Otomatis'">
    </button>

    <template x-if="loading">
        <div class="flex justify-center items-center">
            <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
        </div>
    </template>

    <div>
        <p x-text="message" class="text-sm font-medium"
           :class="{'text-green-600': success, 'text-red-600': !success && message}">
        </p>
    </div>

    <form id="pdfDropzone"
          class="dropzone border-2 border-dashed rounded-lg bg-gray-50 p-8 cursor-pointer">
        @csrf
        <div class="dz-message">
            <p class="font-medium">Tarik file PDF ke sini</p>
            <p class="text-sm text-gray-500">atau klik untuk memilih</p>
        </div>
    </form>

    <div id="downloadArea" class="space-y-2 mt-4"></div>

</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
function pdfSplitter() {
    return {
        loading: false,
        success: false,
        message: '',
        dz: null,

        init() {
            Dropzone.autoDiscover = false;
            this.dz = new Dropzone("#pdfDropzone", {
                url: "{{ route('split') }}",
                method: "post",
                maxFiles: 1,
                acceptedFiles: ".pdf",
                autoProcessQueue: false,
                paramName: "pdf",
                addRemoveLinks: true,
            });
        },

        async scanFile() {
            if (this.dz.files.length === 0) {
                alert("Upload PDF terlebih dahulu.");
                return;
            }

            const file = this.dz.files[0];
            const formData = new FormData();
            formData.append("_token", "{{ csrf_token() }}");
            formData.append("pdf", file);

            this.loading = true;
            this.success = false;
            this.message = "Sedang memindai dan memproses dokumen...";
            document.getElementById("downloadArea").innerHTML = "";

            try {
                const res = await fetch("{{ route('detect.pages') }}", {
                    method: "POST",
                    body: formData
                });

                if (!res.ok) throw new Error("Gagal memindai dokumen");

                const json = await res.json();
                this.loading = false;

                if (json.download_links && json.download_links.length > 0) {
                    this.success = true;
                    this.message = `✅ Halaman IA & Laporan Pelaksanaan (beserta tanda tangan) berhasil displit menjadi ${json.download_links.length} file!`;

                    const area = document.getElementById("downloadArea");
                    json.download_links.forEach(link => {
                        const a = document.createElement("a");
                        a.href = link;
                        a.innerText = "⬇️ Download " + link.split('/').pop();
                        a.className = "block bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded font-semibold";
                        a.setAttribute("download", "");
                        area.appendChild(a);
                    });
                } else {
                    this.success = false;
                    this.message = "❌ Tidak ditemukan halaman IA atau Laporan Pelaksanaan.";
                }

            } catch (err) {
                this.loading = false;
                this.success = false;
                this.message = "⚠️ Terjadi kesalahan: " + err.message;
            }
        }
    }
}
</script>

</body>
</html>