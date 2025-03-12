<main>
    <title>{{env('APP_NAME')}} - Dashboard</title>

    <div>
        <div class="bg-white p-4 shadow rounded-lg max-w-lg mx-auto">
            <h2 class="text-lg font-semibold mb-2">Venue Booking Chatbot</h2>

            <div class="h-64 overflow-y-auto border border-gray-300 p-3 rounded">
                @foreach($responses as $response)
                    @if(isset($response['user']))
                        <div class="user-message">
                            <strong>You:</strong> {{ $response['user'] }}
                        </div>
                    @endif
                    @if(isset($response['bot']))
                        <div class="bot-message">
                            <strong>Bot:</strong> {{ $response['bot'] }}
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="mt-3 flex">
                <input type="text" class="flex-1 p-2 border rounded-lg" wire:model="message" wire:keydown.enter="sendMessage"
                       placeholder="Ask about venue availability..." />
                <button wire:click="sendMessage"
                        class="bg-info text-white px-4 py-2 rounded-r-md hover:bg-warning">Send</button>
            </div>
        </div>
    </div>
</main>
