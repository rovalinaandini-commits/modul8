<x-app-layout>
    <div class="max-w-3xl mx-auto mt-10 bg-white p-6 rounded shadow">
        
        <h2 class="text-xl font-bold mb-6">Edit Berkas</h2>

        <form action="{{ route('upload.update', $upload->id) }}" 
              method="POST" 
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama File -->
            <div>
                <label class="block mb-2 font-semibold">Nama File:</label>
                <input type="text" 
                       name="filename" 
                       value="{{ $upload->filename }}"
                       class="w-full border border-gray-300 p-2 rounded focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- File Lama -->
            <div class="bg-gray-100 p-3 rounded border">
                <p class="text-sm text-gray-700">
                    <strong>File saat ini:</strong> 
                    {{ $upload->filename }}
                </p>
                <a href="{{ asset('storage/' . $upload->filepath) }}"
                   class="mt-1 inline-block text-blue-500 underline"
                   target="_blank">
                    Lihat File
                </a>
            </div>

            <!-- Upload File Baru -->
            <div>
                <label class="block mb-2 font-semibold">Ganti Berkas (Opsional):</label>
                <input type="file" 
                       name="file"
                       class="w-full border border-gray-300 p-2 rounded">
                <p class="text-sm text-gray-500 mt-1">
                    * Biarkan kosong jika tidak ingin mengganti file.
                </p>
            </div>

            <!-- Tombol -->
            <div class="pt-3">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</x-app-layout>
