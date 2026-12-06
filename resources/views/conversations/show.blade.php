<x-app-layout>
    <x-slot name="header">
        <h2 style="color: #ffffff;"
            class="font-semibold text-xl leading-tight">
            Chat with
            {{ $conversation->user_one_id === auth()->id()
                ? $conversation->userTwo->name
                : $conversation->userOne->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div style="background-color: #1e293b;"
                 class="shadow-sm rounded-lg p-4 sm:p-6">

                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

                    <a href="{{ route('conversations.index') }}"
                       style="color: #60a5fa;"
                       class="hover:underline">
                        ← Back to Conversations
                    </a>

                    <form
                        action="{{ route('conversations.clear-history', $conversation) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to clear your chat history? This will only affect your account.');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            style="background-color: #991b1b; color: #ffffff;"
                            class="px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90">
                            Clear Chat History
                        </button>

                    </form>

                </div>

                @if (session('success'))
                    <div style="background-color: #14532d; color: #bbf7d0;"
                         class="p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div style="background-color: #7f1d1d; color: #fecaca;"
                         class="p-3 rounded mb-4">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div style="background-color: #0f172a; border-color: #475569;"
                     class="border rounded-lg p-3 sm:p-4 mb-5 space-y-4">

                    @forelse ($messages as $message)

                        @php
                            $isOwnMessage = $message->sender_id === auth()->id();
                        @endphp

                        <div class="flex items-start gap-2 {{ $isOwnMessage ? 'justify-end' : 'justify-start' }}">

                            <!-- Message Bubble -->
                            <div
                                style="{{ $isOwnMessage
                                    ? 'background-color: #2563eb; color: #ffffff;'
                                    : 'background-color: #334155; color: #ffffff;' }}"
                                class="max-w-[80%] sm:max-w-[70%] rounded-lg p-3 min-w-0">

                                <p style="color: #ffffff;"
                                   class="text-xs font-semibold mb-1">
                                    {{ $isOwnMessage ? 'You' : $message->sender->name }}
                                </p>

                                @if ($message->unsent_at)

                                    <p style="color: #dbeafe;"
                                       class="italic">
                                        This message was unsent.
                                    </p>

                                @else

                                    <p style="color: #ffffff;"
                                       class="whitespace-pre-wrap break-words">{{ $message->message }}</p>

                                @endif

                                <p style="color: #dbeafe;"
                                   class="text-xs mt-2 text-right">
                                    {{ $message->created_at->format('d M Y, h:i A') }}
                                </p>

                            </div>

                            <!-- Three Dots Menu -->
                            <div
                                x-data="{ open: false }"
                                @keydown.escape.window="open = false"
                                class="relative flex-shrink-0 pt-1">

                                <button
                                    type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    aria-label="Message options"
                                    title="Message options"
                                    style="color: #cbd5e1; background-color: #334155;"
                                    class="w-8 h-8 rounded-full flex items-center justify-center text-xl font-bold hover:opacity-80 focus:outline-none focus:ring-2 focus:ring-blue-400">

                                    ⋯

                                </button>

                                <!-- Dropdown Options -->
                                <div
                                    x-cloak
                                    x-show="open"
                                    @click.outside="open = false"
                                    x-transition
                                    style="display: none; background-color: #ffffff; border: 1px solid #cbd5e1;"
                                    class="absolute right-0 top-10 z-50 w-48 rounded-lg shadow-xl overflow-hidden">

                                    <!-- Delete for Me -->
                                    <form
                                        action="{{ route('conversations.messages.delete-for-me', [$conversation, $message]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this message from your chat only?');">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="w-full text-left px-4 py-3 text-sm font-medium hover:bg-gray-100"
                                            style="color: #1e293b;">

                                            Delete for Me

                                        </button>

                                    </form>

                                    <!-- Unsend for Everyone: Only Own Messages -->
                                    @if ($isOwnMessage && !$message->unsent_at)

                                        <form
                                            action="{{ route('conversations.messages.unsend', [$conversation, $message]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Unsend this message for everyone?');">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="w-full text-left px-4 py-3 text-sm font-medium hover:bg-red-50"
                                                style="color: #dc2626; border-top: 1px solid #e2e8f0;">

                                                Unsend for Everyone

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @empty

                        <p style="color: #cbd5e1;"
                           class="text-center py-8">
                            No messages yet. Send your first message!
                        </p>

                    @endforelse

                </div>

                <div class="mb-4">
                    {{ $messages->links() }}
                </div>

                <!-- Send Message Form -->
                <form action="{{ route('conversations.messages.store', $conversation) }}"
                      method="POST">

                    @csrf

                    <label for="message"
                           style="color: #ffffff;"
                           class="block font-semibold mb-2">
                        Write a Message
                    </label>

                    <textarea
                        name="message"
                        id="message"
                        rows="3"
                        required
                        placeholder="Type your message here..."
                        style="background-color: #273449; color: #ffffff; border: 1px solid #64748b;"
                        class="w-full rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 placeholder-gray-400"
                    >{{ old('message') }}</textarea>

                    @error('message')
                        <p style="color: #fca5a5;"
                           class="text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                    <div class="flex justify-end mt-3">
                        <button type="submit"
                            style="background-color: #2563eb; color: #ffffff; padding: 10px 24px; border-radius: 8px;"
                            class="hover:opacity-90">
                            Send Message
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
