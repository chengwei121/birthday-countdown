<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Birthday;
use App\Models\BirthdayWish;
use App\Models\ClearedBirthday;
use App\Models\CustomMessage;

class CountdownController extends Controller
{
    public function setBirthday(Request $request)
    {
        $validated = $request->validate([
            'birthday_date' => 'required|date',
            'birthday_time' => 'nullable|string|max:8',
            'name' => 'required|string|max:255',
            'custom_message' => 'nullable|string|max:255',
        ]);
        $birthday = Birthday::find(1);
        \Log::info('Saving custom_message', ['input' => $validated['custom_message'] ?? null, 'birthday' => $birthday]);
        if ($birthday) {
            $birthday->update([
                'birthday_date' => $validated['birthday_date'],
                'birthday_time' => $validated['birthday_time'] ?? null,
                'name' => $validated['name'],
                'custom_message' => $validated['custom_message'] ?? null,
            ]);
        } else {
            Birthday::create([
                'id' => 1,
                'birthday_date' => $validated['birthday_date'],
                'birthday_time' => $validated['birthday_time'] ?? null,
                'name' => $validated['name'],
                'custom_message' => $validated['custom_message'] ?? null,
            ]);
        }
        return redirect('/')->with('success', 'Birthday, name, time, and custom message updated!');
    }

    public function index()
    {
        // Always use the record with id = 1 for the single birthday system
        $birthday = Birthday::find(1);
        $wishes = [];
        $messages = [];
        if ($birthday) {
            $wishes = $birthday->wishes()->orderBy('created_at', 'desc')->get();
            $messages = $birthday->customMessage()->orderBy('created_at', 'desc')->get();
        }
        // Optionally, clean up any extra records (keep only id = 1)
        Birthday::where('id', '!=', 1)->delete();
        return view('countdown', [
            'birthday' => $birthday,
            'wishes' => $wishes,
            'messages' => $messages
        ]);
    }

    public function addWish(Request $request)
    {
        $request->validate([
            'wish' => 'required|string|max:255',
        ]);
        $birthday = Birthday::first();
        if ($birthday) {
            BirthdayWish::create([
                'birthday_id' => $birthday->id,
                'birthday_date' => $birthday->birthday_date,
                'wish' => $request->wish,
            ]);
        }
        return redirect('/')->with('success', 'Birthday wish saved!');
    }

    public function clearBirthday(Request $request)
    {
        // Log the clear event
        ClearedBirthday::create([]);
        // Delete the single birthday record and all wishes
        $birthday = Birthday::find(1);
        if ($birthday) {
            $birthday->wishes()->delete();
            $birthday->delete();
        }
        return redirect('/')->with('success', 'Birthday and wishes cleared!');
    }

    public function updateCustomMessage(Request $request)
    {
        $request->validate([
            'custom_message' => 'nullable|string|max:20',
        ]);
        $birthday = Birthday::find(1);
        if ($birthday) {
            // Always create a new message (send)
            \App\Models\CustomMessage::create([
                'birthday_id' => $birthday->id,
                'message' => $request->custom_message,
            ]);
        }
        return redirect('/')->with('success', 'Custom birthday message sent!');
    }
}
