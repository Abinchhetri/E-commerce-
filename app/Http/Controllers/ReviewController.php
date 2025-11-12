<?php
// app/Http/Controllers/ReviewController.php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a new review for a product
     */
    public function store(Request $request, Product $product)
    {
        // Validate the request
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        // Check if user already reviewed this product
        $existingReview = Review::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingReview) {
            return redirect()->back()
                ->with('error', 'You have already reviewed this product.');
        }

        // Check if user has purchased this product (optional)
        // Uncomment if you want to enforce this rule
        /*
        $hasPurchased = \App\Models\OrderItem::whereHas('order', function($query) {
            $query->where('user_id', Auth::id())
                  ->where('status', 'delivered');
        })->where('product_id', $product->id)->exists();

        if (!$hasPurchased) {
            return redirect()->back()
                ->with('error', 'You can only review products you have purchased.');
        }
        */

        // Create the review
        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_approved' => false // Reviews need admin approval
        ]);

        return redirect()->back()
            ->with('success', 'Thank you! Your review has been submitted and is pending approval.');
    }

    /**
     * Delete user's own review
     */
    public function destroy(Review $review)
    {
        // Check if the review belongs to the authenticated user
        if ($review->user_id !== Auth::id()) {
            abort(403, 'You can only delete your own reviews.');
        }

        $review->delete();

        return redirect()->back()
            ->with('success', 'Review deleted successfully.');
    }
}
