<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Venue;
use Rubix\ML\Datasets\Unlabeled;
use Rubix\ML\Transformers\TextNormalizer;
use Rubix\ML\Transformers\WordCountVectorizer;
use Rubix\ML\Datasets\Labeled;

class Welcome extends Component
{
    public $message;
    public $responses = [];
    private $normalizer;
    private $vectorizer;

    public function mount()
    {
        // Ensure transformers are properly instantiated
        $this->normalizer = new TextNormalizer();
        $this->vectorizer = new WordCountVectorizer();

        // Fit the vectorizer with dummy data to avoid errors
        $dummyData = new Labeled([['hello', 'world']], ['dummy']);
        $this->vectorizer->fit($dummyData);
    }

    public function sendMessage()
    {
        // Properly instantiate the transformers
        $this->normalizer = new TextNormalizer();
        $this->vectorizer = new WordCountVectorizer();

        if (!empty($this->message)) {
            $userMessage = $this->message;
            $this->responses[] = ['user' => $userMessage];

            // Ensure transformers are still set before calling transform()
            if (is_null($this->normalizer) || is_null($this->vectorizer)) {
                return "Bot is not ready yet. Try again later.";
            }

            // Process query
            $botResponse = $this->processQuery($userMessage);
            $this->responses[] = ['bot' => $botResponse];

            // Clear input field
            $this->message = '';
        }
    }

    private function processQuery($message)
    {
        // Convert message into an array (as expected by Rubix ML)
        $messageArray = [[strtolower($message)]];

        // Ensure the normalizer is applied correctly
        $this->normalizer->transform($messageArray);

        // Convert to a dataset before vectorization
        $dataset = new Labeled($messageArray, ['query']);

        $samples = $dataset->samples(); // ✅ Store first
        $dataset = new Unlabeled($samples); // No labels needed

        $this->vectorizer->fit($dataset); // ✅ First, fit the vectorizer
        $this->vectorizer->transform($samples); // ✅ Then transform

        // Check if user is asking about venues
        if (str_contains(strtolower($message), 'available venue') || str_contains(strtolower($message), 'venues')) {
            return $this->getAvailableVenues();
        }

        return "I'm not sure I understand. Try asking about available venues.";
    }

    private function getAvailableVenues()
    {
        $venues = Venue::where('is_available', true)->get();
        if ($venues->isEmpty()) {
            return "No venues are available at the moment.";
        }
        return "Available venues: " . implode(", ", $venues->pluck('name')->toArray());
    }

    public function render()
    {
        return view('livewire.welcome');
    }
}
