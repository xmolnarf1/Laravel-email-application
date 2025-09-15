<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Template') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('templates.update', $template) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Template Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $template->name) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700">Email Subject</label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject', $template->subject) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="content_text" class="block text-sm font-medium text-gray-700">Plain Text Content</label>
                            <textarea name="content_text" id="content_text" rows="6" required
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('content_text', $template->content_text) }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">
                                Available placeholders: @{{first_name}}, @{{last_name}}, @{{greeting}}
                            </p>
                        </div>

                        <div>
                            <label for="content_html" class="block text-sm font-medium text-gray-700">HTML Content (optional)</label>
                            <textarea name="content_html" id="content_html" rows="6"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('content_html', $template->content_html) }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">
                                Available placeholders: @{{first_name}}, @{{last_name}}, @{{greeting}}
                            </p>
                        </div>

                        <div class="flex items-center justify-end gap-x-4">
                            <a href="{{ route('templates.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="inline-flex justify-center rounded-md border border-transparent bg-blue-600 py-2 px-4 text-sm font-medium text-black shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Update Template
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>