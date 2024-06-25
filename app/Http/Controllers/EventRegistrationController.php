<?php

namespace App\Http\Controllers;

use App\Models\EventRegisterEmail;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    public function verifyEmail($ulid)
    {
        $verification = EventRegisterEmail::where('ulid', $ulid)->first();

        if ($verification && !$verification->verified) {
            $verification->verified = true;
            $verification->save();

            session()->flash('auth-message', 'Email verified. You can now register for the event.');
            // Prefill the email field in the registration form (assuming Livewire component)
            $email = $verification->email;
            $this->dispatchBrowserEvent('refresh-page');

            return view('livewire.guest-user.show', compact('email'));
        } else {
            session()->flash('auth-message', 'Invalid verification link.');
            return view('livewire.guest-user.show');
        }
    }
}

