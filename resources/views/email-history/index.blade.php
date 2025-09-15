<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Email History') }}
        </h2>
    </x-slot>

{{--    <form method="GET" action="{{ route('email-history.index') }}" class="mb-4">--}}
{{--        <div class="flex items-center">--}}
{{--            <label for="task" class="mr-2 text-xs font-medium text-gray-500">Filter by Task</label>--}}
{{--            <select name="task" id="task" class="form-select rounded-md border-gray-300">--}}
{{--                <option value="">All Tasks</option>--}}
{{--                <option value="task1">Task 1</option>--}}
{{--                <option value="task2">Task 2</option>--}}
{{--                <!-- Add more options based on your task list -->--}}
{{--            </select>--}}
{{--            <button type="submit" class="ml-2 bg-blue-500 text-white px-4 py-2 rounded">Filter</button>--}}
{{--        </div>--}}
{{--    </form>--}}



    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if($history->isEmpty())
                        <p class="text-gray-500">No email history found.</p>
                    @else
                        <div class="overflow-x-auto">
                            <!-- Inside your email-history.index.blade.php -->
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recipient</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sent At</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($history as $email)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $email->contact->first_name }} {{ $email->contact->last_name }}
                                            <br>
                                            <small class="text-gray-500">{{ $email->contact->email }}</small>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $email->template->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $email->subject }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $email->sent_at->format('Y-m-d H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('email-history.duplicate', $email->id) }}" class="text-indigo-600 hover:text-indigo-900">Duplicate</a>
                                            <br>
                                            <a href="{{ route('email-history.edit', $email->id) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $history->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
