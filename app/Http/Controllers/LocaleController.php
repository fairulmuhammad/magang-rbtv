<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocaleController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'locale' => 'required|in:en,id',
        ]);

        $user = Auth::user();
        if ($user) {
            $user->locale = $request->input('locale');
            $user->save();
        }

        return redirect()->back();
    }
}
