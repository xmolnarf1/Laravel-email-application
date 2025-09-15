<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Schedule New Email') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('scheduled-emails.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Template</label>
                            <select name="template_id" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}">{{ $template->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Recipients</label>
                            <select name="contact_ids[]" multiple required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @foreach($contacts as $contact)
                                    <option value="{{ $contact->id }}">
                                        {{ $contact->first_name }} {{ $contact->last_name }} ({{ $contact->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Schedule Date/Time</label>
                            <input type="datetime-local" name="scheduled_at" required
                                   class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                   min="{{ now()->format('Y-m-d\TH:i') }}">
                        </div>

                        <div class="mb-4">
{{--                            <label class="block text-gray-700 text-sm font-bold mb-2">Attachments</label>--}}
{{--                            <input type="file" name="attachments[]" multiple--}}
{{--                                   class="block w-full text-sm text-gray-500--}}
{{--                                          file:mr-4 file:py-2 file:px-4--}}
{{--                                          file:rounded-md file:border-0--}}
{{--                                          file:text-sm file:font-semibold--}}
{{--                                          file:bg-blue-50 file:text-blue-700--}}
{{--                                          hover:file:bg-blue-100">--}}
                        </div>

                        <div class="flex items-center justify-end">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-black font-bold py-2 px-4 rounded">
                                Schedule Email
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>