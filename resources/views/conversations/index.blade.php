<x-app-layout>
    <x-slot name="header">
        <h2 style="color: #ffffff;"
            class="font-semibold text-xl leading-tight">
            My Conversations
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div style="background-color: #1e293b;"
                 class="shadow-sm rounded-lg p-6">

                <h3 style="color: #ffffff;"
                    class="text-lg font-bold mb-5">
                    Messages
                </h3>

                @forelse ($conversations as $conversation)

                    @php
                        $otherUser = $conversation->user_one_id === auth()->id()
                            ? $conversation->userTwo
                            : $conversation->userOne;

                        $latestMessage = $conversation->messages->first();
                    @endphp

                    <a href="{{ route('conversations.show', $conversation) }}"
                       style="border-color: #475569; background-color: #273449;"
                       class="block border rounded-lg p-4 mb-3 hover:opacity-90">

                        <div class="flex justify-between items-center gap-3">

                            <div>
                                <h4 style="color: #ffffff;"
                                    class="font-semibold">
                                    {{ $otherUser->name }}
                                </h4>

                                <p style="color: #cbd5e1;"
                                   class="text-sm mt-1">
                                    @if ($latestMessage)
                                        {{ $latestMessage->message }}
                                    @else
                                        No messages yet. Start a conversation!
                                    @endif
                                </p>

                                <p style="color: #94a3b8;"
                                   class="text-xs mt-2">
                                    Conversation ID: {{ $conversation->id }}
                                </p>
                            </div>

                            <span style="color: #60a5fa;"
                                  class="text-sm font-semibold">
                                Open Chat →
                            </span>

                        </div>

                    </a>

                @empty

                    <div class="text-center py-10">
                        <h4 style="color: #ffffff;"
                            class="text-lg font-semibold">
                            No Conversations Yet
                        </h4>

                        <p style="color: #cbd5e1;" class="mt-2">
                            Accept an exchange request to start messaging.
                        </p>

                        <a href="{{ route('exchange-requests.received') }}"
                           style="background-color: #2563eb; color: #ffffff;"
                           class="inline-block mt-4 px-5 py-2 rounded-lg">
                            View Received Requests
                        </a>
                    </div>

                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>
