<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\OrderItem;
use App\Models\User;

class BookPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Book $book): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->isAdmin();
    }

    public function review(User $user, Book $book): bool
    {
        if (! $user->hasVerifiedEmail()) {
            return false;
        }

        return OrderItem::query()
            ->where('book_id', $book->id)
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->whereIn('status', ['processing', 'completed']);
            })
            ->exists();
    }
}
