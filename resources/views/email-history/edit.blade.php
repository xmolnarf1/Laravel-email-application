<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Email History') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('email-history.update', $emailHistory) }}" method="POST">
                        @csrf
                        @method('PUT') <!-- This is important for PUT requests -->

                        <div class="mb-4">
                            <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject', $emailHistory->subject) }}" class="mt-1 block w-full" required>
                        </div>

                        <div class="mb-4">
                            <label for="body" class="block text-sm font-medium text-gray-700">Body</label>
                            <textarea name="body" id="body" class="mt-1 block w-full" rows="5" required>{{ old('body', $emailHistory->body) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="recipient" class="block text-sm font-medium text-gray-700">Recipient</label>
                            <input type="email" name="recipient" id="recipient" value="{{ old('recipient', $emailHistory->contact->email) }}" class="mt-1 block w-full" required>
                        </div>

                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white border border-transparent rounded-md shadow-sm hover:bg-blue-700">
                            Update Email History
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
