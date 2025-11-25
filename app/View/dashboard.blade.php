<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Form Upload Berkas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Upload Berkas</h3>

                    <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label for="file" class="block font-medium text-sm text-gray-700">Pilih Berkas</label>
                            <input type="file" name="file" id="file"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Upload
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar File -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Daftar File</h3>

                    @if($uploads->count() > 0)
                        <table class="min-w-full table-auto border-collapse border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Nama File</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($uploads as $file)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $file->filename }} <br>
                                            <a href="{{ asset('storage/' . $file->filepath) }}"
                                               class="text-blue-400 underline" target="_blank">
                                               Lihat
                                            </a>
                                        </td>

                                        <td class="border border-gray-300 px-4 py-2 space-x-2">

                                            @if(auth()->user()->isAdmin() || $file->user_id == auth()->id())

                                                <!-- Tombol Edit -->
                                                <a href="{{ route('upload.edit', $file->id) }}"
                                                   class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 inline-block">
                                                    Edit
                                                </a>

                                                <!-- Tombol Hapus -->
                                                <form action="{{ route('upload.destroy', $file->id) }}"
                                                      method="POST"
                                                      class="inline-block"
                                                      onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                        Hapus
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-gray-500 italic">Tidak ada aksi</span>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @else
                        <p class="text-gray-500">Belum ada file yang diupload.</p>
                    @endif
                </div>
            </div>

            <!-- Daftar User (Admin Only) -->
            @if(auth()->user()->isAdmin())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold mb-4">Daftar User</h3>

                        <table class="min-w-full table-auto border-collapse border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Name</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Email</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">{{ $user->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $user->email }}</td>
                                        <td class="border border-gray-300 px-4 py-2">

                                            @if($user->id != auth()->id())

                                                <form action="{{ route('users.destroy', $user->id) }}"
                                                      method="POST"
                                                      class="inline-block"
                                                      onsubmit="return confirm('Yakin ingin menghapus user ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                        Hapus User
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-gray-500 italic">Akun Anda</span>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            @endif

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
