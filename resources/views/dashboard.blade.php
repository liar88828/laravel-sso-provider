<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}


                    <div class="mt-6">
                        <h3 class="font-bold text-lg mb-2">OAuth Clients</h3>
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        ID
                                    </th>
                                    <th
                                        class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Name
                                    </th>
                                    <th
                                        class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Redirect
                                    </th>
                                    <th
                                        class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Back
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($clients as $client)
                                    <tr>
                                        <td class="px-4 py-2">{{ $client->id }}</td>
                                        <td class="px-4 py-2">{{ $client->name }}</td>
                                        <td class="px-4 py-2">
                                            @php
                                                if (is_string($client->redirect_uris)) {
                                                    $redirects = json_decode($client->redirect_uris, true);
                                                } else {
                                                    $redirects = $client->redirect_uris; // sudah array
                                                }

                                                $redirectUrl = is_array($redirects)
                                                    ? $redirects[0] ?? null
                                                    : $redirects;
                                            @endphp

                                            {{ $redirectUrl }}


                                        </td>
                                        <td class="px-4 py-2">
                                            <a href="{{ $redirectUrl }}"
                                                class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-md 
                      hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                Back
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>



                    <td class="px-4 py-2">
                        <a href="{{ url()->previous() }}"
                            class="inline-flex items-center px-3 py-1 bg-gray-600 text-white text-xs font-semibold rounded-md 
              hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Back
                        </a>
                    </td>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
