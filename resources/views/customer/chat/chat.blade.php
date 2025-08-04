<x-customer-layout>
    <div class="max-w-7xl mx-auto h-[80vh] mb-10 mt-10 bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 flex">

        <!-- Sidebar Kontak -->
        <div class="w-1/3 border-r border-gray-200 p-4 overflow-y-auto">
            <h2 class="text-xl font-bold mb-4">Pesan</h2>
            <ul class="space-y-3">
                @foreach ($contacts as $contact)
                    <li>
                        <a href="{{ route('customer.chat.index', $contact->id) }}"
                        class="block p-3 rounded-lg hover:bg-gray-100 {{ $currentContact && $currentContact->id === $contact->id ? 'bg-gray-100' : '' }}">
                            <div class="font-semibold">{{ $contact->name }}</div>
                            <div class="text-sm text-gray-500 truncate">Pesan terakhir...</div>
                        </a>
                    </li>
                @endforeach

            </ul>
        </div>

        <!-- Chat Window -->
        <div class="w-2/3 flex flex-col">
            <!-- Header -->
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold">Chat dengan {{ $currentContact->name ?? 'Pilih kontak' }}</h3>
            </div>

            <!-- Chat Body -->
            <div class="flex-1 p-4 space-y-4 overflow-y-auto bg-gray-50">
                @foreach ($messages as $message)
                    <div class="flex {{ $message->from_user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div class="{{ $message->from_user_id === auth()->id() ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800' }} px-4 py-2 rounded-lg max-w-xs">
                            {{ $message->content }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Chat Input -->
            <form action="{{ route('customer.chat.store') }}" method="POST" class="p-4 border-t border-gray-200 flex">
                @csrf
                <input type="hidden" name="to_user_id" value="{{ $currentContact->id ?? '' }}">
                <input type="text" name="content" placeholder="Tulis pesan..." class="flex-1 border rounded-lg px-4 py-2 mr-2 focus:outline-none focus:ring focus:border-blue-300">
                <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Kirim</button>
            </form>
        </div>

    </div>
</x-customer-layout>

