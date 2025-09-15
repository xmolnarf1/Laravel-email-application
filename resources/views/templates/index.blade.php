<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Email Templates') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-semibold">Your Templates</h1>
                        <a href="{{ route('templates.create') }}" class="bg-blue-500 hover:bg-blue-700 text-black font-bold py-2 px-4 rounded">
                            New Template
                        </a>
                    </div>

                    <div class="mb-4">
                        <form action="{{ route('templates.index') }}" method="GET" class="flex gap-2">
                            <input type="text" name="search" placeholder="Search templates..."
                                   class="border rounded px-3 py-2 flex-grow" value="{{ request('search') }}">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                Search
                            </button>
                        </form>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($templates as $template)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $template->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $template->subject }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('templates.edit', $template) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
{{--                                        <a href="{{ route('templates.duplicate', $template) }}" class="text-green-600 hover:text-green-900 mr-3">Duplicate</a>--}}
                                        <form action="{{ route('templates.duplicate', $template) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-900">Duplicate</button>
                                        </form>
                                        <form action="{{ route('templates.destroy', $template) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                        No templates found. <a href="{{ route('templates.create') }}" class="text-blue-500 hover:text-blue-700">Create your first template</a>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>