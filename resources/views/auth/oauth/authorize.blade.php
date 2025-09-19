<x-app-layout>
    <div class="max-w-2xl mx-auto mt-10 p-6 bg-gray-800 rounded-lg shadow text-white">
        <h1 class="text-2xl font-bold mb-4">Authorize Request</h1>

        <p class="mb-6">
            <strong>{{ $client->name }}</strong> is requesting access to your account.
        </p>

        @if (count($scopes) > 0)
            <p class="mb-3">This application will be able to:</p>
            <ul class="list-disc list-inside mb-6">
                @foreach ($scopes as $scope)
                    <li>{{ $scope->description }}</li>
                @endforeach
            </ul>
        @endif

        <div class="flex gap-4">
            {{-- Approve --}}
            <form method="POST" action="{{ route('passport.authorizations.approve') }}">
                @csrf
                <input type="hidden" name="state" value="{{ $request->state }}">
                <input type="hidden" name="client_id" value="{{ $client->id }}">
                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                <button type="submit"
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 rounded text-white font-semibold">
                    Authorize
                </button>
            </form>

            {{-- Deny --}}
            <form method="POST" action="{{ route('passport.authorizations.deny') }}">
                @csrf
                @method('DELETE')
                <input type="hidden" name="state" value="{{ $request->state }}">
                <input type="hidden" name="client_id" value="{{ $client->id }}">
                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded text-white font-semibold">
                    Deny
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
