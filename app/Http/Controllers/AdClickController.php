<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;

class AdClickController extends Controller
{
    /**
     * Handle ad click tracking and redirect.
     */
    public function click(Request $request, $id)
    {
        $ad = Ad::findOrFail($id);

        // Increment click count
        $ad->incrementClicks();

        // Redirect to the ad's target URL
        return redirect($ad->link_url);
    }

    /**
     * Handle ad view tracking (called via AJAX).
     */
    public function view(Request $request, $id)
    {
        // Fire and forget - don't wait for DB write
        dispatch(function () use ($id) {
            if ($ad = Ad::find($id)) {
                $ad->incrementViews();
            }
        })->afterResponse();

        return response()->json(['status' => 'success']);
    }
}
