<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Received Exchange Requests
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if (session('success'))
                    <div style="background:#dcfce7;color:#166534;padding:12px;margin-bottom:15px;border-radius:6px;">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div style="background:#fee2e2;color:#991b1b;padding:12px;margin-bottom:15px;border-radius:6px;">
                        {{ session('error') }}
                    </div>
                @endif

                @forelse ($requests as $request)

                    <div style="border:1px solid #ddd;padding:18px;margin-bottom:15px;border-radius:8px;">

                        <h3 class="text-lg font-bold">
                            {{ $request->skill->name }}
                        </h3>

                        <p class="mt-2">
                            <strong>Requested By:</strong>
                            {{ $request->sender->name }}
                        </p>

                        <p class="mt-2">
                            <strong>Message:</strong>
                            {{ $request->message ?? 'No message provided.' }}
                        </p>

                        <p class="mt-2">
                            <strong>Status:</strong>
                            {{ ucfirst($request->status) }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2">
                            Received: {{ $request->created_at->format('d M Y, h:i A') }}
                        </p>

                        @if ($request->status === 'pending')

                            <div class="flex gap-3 mt-4">

                                <form action="{{ route('exchange-requests.accept', $request->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        style="background:#16a34a;color:white;padding:9px 18px;border-radius:6px;border:none;cursor:pointer;">
                                        Accept
                                    </button>
                                </form>

                                <form action="{{ route('exchange-requests.reject', $request->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        style="background:#dc2626;color:white;padding:9px 18px;border-radius:6px;border:none;cursor:pointer;">
                                        Reject
                                    </button>
                                </form>

                            </div>

                        @elseif ($request->status === 'accepted')

                            <form action="{{ route('exchange-requests.complete', $request->id) }}" method="POST" class="mt-4">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    style="background:#2563eb;color:white;padding:9px 18px;border-radius:6px;border:none;cursor:pointer;">
                                    Mark as Completed
                                </button>
                            </form>

                        @endif

                    </div>

                @empty

                    <p class="text-gray-600">
                        You have not received any exchange requests yet.
                    </p>

                @endforelse

                <div class="mt-6">
                    <a href="{{ route('skills.index') }}"
                       style="background:#4b5563;color:white;padding:10px 18px;border-radius:6px;text-decoration:none;">
                        Browse Skills
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
