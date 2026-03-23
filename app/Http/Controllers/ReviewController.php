<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use App\Notifications\AdminNewReviewNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book): RedirectResponse
    {
        $authorization = Gate::inspect('review', $book);

        if (! $authorization->allowed()) {
            return back()->with('error', $authorization->message() ?: 'You can only review books that you have purchased.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review = Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'book_id' => $book->id,
            ],
            $validated
        );

        if ($review->wasRecentlyCreated) {
            $admins = User::admins()->get();

            foreach ($admins as $admin) {
                $admin->notify(
                    new AdminNewReviewNotification($review->load(['user', 'book']))
                );
            }
        }

        return back()->with(
            'success',
            $review->wasRecentlyCreated
                ? 'Review submitted successfully.'
                : 'Review updated successfully.'
        );
    }

    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);
        $review->delete();

        return back()->with('success', 'Review deleted successfully.');
    }
}
