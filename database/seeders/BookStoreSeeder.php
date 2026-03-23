<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BookStoreSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@pageturner.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        $customer1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        $customer2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        $customer3 = User::create([
            'name' => 'Aira Santos',
            'email' => 'aira@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        $fiction = Category::create([
            'name' => 'Fiction',
            'description' => 'Fictional stories and novels',
        ]);

        $science = Category::create([
            'name' => 'Science',
            'description' => 'Science and technology books',
        ]);

        $history = Category::create([
            'name' => 'History',
            'description' => 'Historical books and references',
        ]);

        $book1 = Book::create([
            'category_id' => $fiction->id,
            'title' => 'The Lost Kingdom',
            'author' => 'Michael Harper',
            'isbn' => '9780000000001',
            'price' => 19.99,
            'stock_quantity' => 50,
            'description' => 'An epic fantasy adventure.',
        ]);

        $book2 = Book::create([
            'category_id' => $fiction->id,
            'title' => 'Mystery of the Night',
            'author' => 'Sarah Blake',
            'isbn' => '9780000000002',
            'price' => 14.99,
            'stock_quantity' => 30,
            'description' => 'A thrilling mystery novel.',
        ]);

        $book3 = Book::create([
            'category_id' => $science->id,
            'title' => 'The Science of Everything',
            'author' => 'Dr. Alan Moore',
            'isbn' => '9780000000003',
            'price' => 29.99,
            'stock_quantity' => 20,
            'description' => 'Understanding the world through science.',
        ]);

        $book4 = Book::create([
            'category_id' => $history->id,
            'title' => 'Echoes of Civilizations',
            'author' => 'Marina Cruz',
            'isbn' => '9780000000004',
            'price' => 24.50,
            'stock_quantity' => 15,
            'description' => 'A readable tour through major world civilizations.',
        ]);

        $order1 = Order::create([
            'user_id' => $customer1->id,
            'total_amount' => 34.98,
            'status' => 'completed',
        ]);

        $order2 = Order::create([
            'user_id' => $customer2->id,
            'total_amount' => 29.99,
            'status' => 'processing',
        ]);

        $order3 = Order::create([
            'user_id' => $customer3->id,
            'total_amount' => 44.49,
            'status' => 'completed',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'book_id' => $book1->id,
            'quantity' => 1,
            'unit_price' => 19.99,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'book_id' => $book2->id,
            'quantity' => 1,
            'unit_price' => 14.99,
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'book_id' => $book3->id,
            'quantity' => 1,
            'unit_price' => 29.99,
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'book_id' => $book2->id,
            'quantity' => 1,
            'unit_price' => 14.99,
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'book_id' => $book4->id,
            'quantity' => 1,
            'unit_price' => 29.50,
        ]);

        Review::create([
            'user_id' => $customer1->id,
            'book_id' => $book1->id,
            'rating' => 5,
            'comment' => 'Amazing story! Highly recommended.',
        ]);

        Review::create([
            'user_id' => $customer2->id,
            'book_id' => $book3->id,
            'rating' => 4,
            'comment' => 'Very informative and well written.',
        ]);

        Review::create([
            'user_id' => $customer3->id,
            'book_id' => $book2->id,
            'rating' => 4,
            'comment' => 'Fast-paced and easy to finish.',
        ]);
    }
}
