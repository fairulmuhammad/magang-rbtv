<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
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
        $ad = Ad::findOrFail($id);
        
        // Increment view count
        $ad->incrementViews();
        
        return response()->json(['status' => 'success']);
    }
}
