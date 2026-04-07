<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use App\Models\SwapRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@bookswap.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'city' => 'New York',
            'is_active' => true,
        ]);

        // Create Regular Users
        $users = [];
        $userNames = [
            ['name' => 'Alex Morgan', 'email' => 'alex@bookswap.com', 'city' => 'Amman'],
            ['name' => 'Sarah Lee', 'email' => 'sarah@bookswap.com', 'city' => 'London'],
            ['name' => 'Jordan Kim', 'email' => 'jordan@bookswap.com', 'city' => 'Paris'],
            ['name' => 'Elena Rodriguez', 'email' => 'elena@bookswap.com', 'city' => 'Madrid'],
            ['name' => 'Marcus Sterling', 'email' => 'marcus@bookswap.com', 'city' => 'Berlin'],
        ];
        foreach ($userNames as $u) {
            $users[] = User::create(array_merge($u, [
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
            ]));
        }

        // Create Authors
        $authors = [];
        $authorData = [
            ['name' => 'F. Scott Fitzgerald', 'bio' => 'American novelist and short story writer.', 'country' => 'USA', 'birth_date' => '1896-09-24'],
            ['name' => 'James Clear', 'bio' => 'Author and speaker focused on habits and decision making.', 'country' => 'USA', 'birth_date' => '1986-01-22'],
            ['name' => 'Frank Herbert', 'bio' => 'American science-fiction author.', 'country' => 'USA', 'birth_date' => '1920-10-08'],
            ['name' => 'Yuval Noah Harari', 'bio' => 'Israeli historian and author.', 'country' => 'Israel', 'birth_date' => '1976-02-24'],
            ['name' => 'Matt Haig', 'bio' => 'English novelist and journalist.', 'country' => 'UK', 'birth_date' => '1975-07-03'],
            ['name' => 'J.K. Rowling', 'bio' => 'British author known for the Harry Potter series.', 'country' => 'UK', 'birth_date' => '1965-07-31'],
            ['name' => 'George Orwell', 'bio' => 'English novelist, essayist, and critic.', 'country' => 'UK', 'birth_date' => '1903-06-25'],
            ['name' => 'Harper Lee', 'bio' => 'American novelist known for To Kill a Mockingbird.', 'country' => 'USA', 'birth_date' => '1926-04-28'],
            ['name' => 'Thomas Koulopoulos', 'bio' => 'Author and speaker on innovation.', 'country' => 'USA', 'birth_date' => '1960-01-01'],
            ['name' => 'John McMurry', 'bio' => 'American chemist and author of organic chemistry textbooks.', 'country' => 'USA', 'birth_date' => '1942-07-27'],
            ['name' => 'Marcus Aurelius', 'bio' => 'Roman Emperor and Stoic philosopher.', 'country' => 'Roman Empire', 'birth_date' => '0121-04-26'],
            ['name' => 'Herman Melville', 'bio' => 'American novelist, short story writer, and poet.', 'country' => 'USA', 'birth_date' => '1819-08-01'],
            ['name' => 'J.D. Salinger', 'bio' => 'American writer known for The Catcher in the Rye.', 'country' => 'USA', 'birth_date' => '1919-01-01'],
        ];
        foreach ($authorData as $a) {
            $authors[] = Author::create($a);
        }

        // Create Genres
        $genres = [];
        $genreData = [
            ['name' => 'Fiction', 'slug' => 'fiction', 'description' => 'Literary works created from the imagination.'],
            ['name' => 'Non-Fiction', 'slug' => 'non-fiction', 'description' => 'Factual writing about real events and people.'],
            ['name' => 'Sci-Fi & Fantasy', 'slug' => 'sci-fi-fantasy', 'description' => 'Science fiction and fantasy literature.'],
            ['name' => 'Self-Help', 'slug' => 'self-help', 'description' => 'Books focused on personal improvement.'],
            ['name' => 'History', 'slug' => 'history', 'description' => 'Books about historical events and eras.'],
            ['name' => 'Classic Literature', 'slug' => 'classic-literature', 'description' => 'Timeless works of literary fiction.'],
            ['name' => 'Textbooks', 'slug' => 'textbooks', 'description' => 'Educational and academic textbooks.'],
            ['name' => 'Philosophy', 'slug' => 'philosophy', 'description' => 'Works exploring fundamental questions of existence.'],
        ];
        foreach ($genreData as $g) {
            $genres[] = Genre::create($g);
        }

        // Create Books
        $bookData = [
            ['title' => 'The Great Gatsby', 'owner' => 0, 'author' => 0, 'genres' => [0, 5], 'condition' => 'Like New', 'isbn' => '978-0743273565', 'description' => 'Set in the Jazz Age on Long Island, the novel depicts narrator Nick Carraway\'s interactions with mysterious millionaire Jay Gatsby and Gatsby\'s obsession to reunite with his former lover, Daisy Buchanan.', 'city' => 'Amman'],
            ['title' => 'Atomic Habits', 'owner' => 1, 'author' => 1, 'genres' => [3], 'condition' => 'New', 'is_available' => false, 'isbn' => '978-0735211292', 'description' => 'Tiny Changes, Remarkable Results. An easy & proven way to build good habits & break bad ones.', 'city' => 'London'],
            ['title' => 'Dune', 'owner' => 2, 'author' => 2, 'genres' => [2], 'condition' => 'Like New', 'isbn' => '978-0441172719', 'description' => 'Set on the desert planet Arrakis, Dune is the story of the boy Paul Atreides and his journey to become the messianic figure known as Muad\'Dib.', 'city' => 'Paris'],
            ['title' => 'Sapiens', 'owner' => 3, 'author' => 3, 'genres' => [4, 1], 'condition' => 'Fair', 'isbn' => '978-0062316097', 'description' => 'A brief history of humankind exploring how Homo Sapiens came to dominate the world.', 'city' => 'Madrid'],
            ['title' => 'The Midnight Library', 'owner' => 4, 'author' => 4, 'genres' => [0], 'condition' => 'Good', 'isbn' => '978-0525559474', 'description' => 'Between life and death there is a library, and within that library, the shelves go on forever.', 'city' => 'Berlin'],
            ['title' => 'Harry Potter and the Philosopher\'s Stone', 'owner' => 0, 'author' => 5, 'genres' => [0, 2], 'condition' => 'New', 'isbn' => '978-0747532699', 'description' => 'Harry Potter has never even heard of Hogwarts when the letters start dropping on the doormat.', 'city' => 'Amman'],
            ['title' => 'The Art of Innovation', 'owner' => 0, 'author' => 8, 'genres' => [1, 3], 'condition' => 'Like New', 'isbn' => '978-0385499842', 'description' => 'Tom Kelley reveals the strategies behind IDEO\'s wildly imaginative culture of innovation.', 'city' => 'Amman'],
            ['title' => 'Organic Chemistry', 'owner' => 1, 'author' => 9, 'genres' => [6], 'condition' => 'Good', 'isbn' => '978-1305080485', 'description' => 'A comprehensive guide to organic chemistry principles and reactions.', 'city' => 'London'],
            ['title' => '1984', 'owner' => 2, 'author' => 6, 'genres' => [0, 2], 'condition' => 'Good', 'isbn' => '978-0451524935', 'description' => 'A dystopian novel set in Airstrip One, a province of the superstate Oceania.', 'city' => 'Paris'],
            ['title' => 'To Kill a Mockingbird', 'owner' => 3, 'author' => 7, 'genres' => [0, 5], 'condition' => 'Fair', 'isbn' => '978-0061120084', 'description' => 'The unforgettable novel of a childhood in a sleepy Southern town and the crisis of conscience that rocked it.', 'city' => 'Madrid'],
            ['title' => 'Meditations', 'owner' => 4, 'author' => 10, 'genres' => [7], 'condition' => 'New', 'isbn' => '978-0140449334', 'description' => 'The private thoughts of the world\'s most powerful man, giving a remarkable series of challenging spiritual reflections.', 'city' => 'Berlin'],
            ['title' => 'Moby Dick', 'owner' => 0, 'author' => 11, 'genres' => [0, 5], 'condition' => 'Fair', 'isbn' => '978-0142437247', 'description' => 'The voyage of the whaling ship Pequod and its captain, Ahab, who relentlessly pursues the great white whale.', 'city' => 'Amman'],
            ['title' => 'The Catcher in the Rye', 'owner' => 1, 'author' => 12, 'genres' => [0, 5], 'condition' => 'Good', 'isbn' => '978-0316769488', 'description' => 'The story of Holden Caulfield and his days as a teenager in New York City.', 'city' => 'London'],
        ];

        $books = [];
        foreach ($bookData as $b) {
            $book = Book::create([
                'owner_user_id' => $users[$b['owner']]->id,
                'author_id' => $authors[$b['author']]->id,
                'title' => $b['title'],
                'isbn' => $b['isbn'] ?? null,
                'language' => 'English',
                'publication_date' => now()->subYears(rand(1, 50)),
                'condition' => $b['condition'],
                'description' => $b['description'],
                'city' => $b['city'],
                'is_available' => $b['is_available'] ?? true,
                'swap_preference' => 'Any',
            ]);
            $book->genres()->attach(array_map(fn($i) => $genres[$i]->id, $b['genres']));
            $books[] = $book;
        }

        // Wishlists
        $users[0]->wishlistedBooks()->attach($books[2]->id);
        $users[0]->wishlistedBooks()->attach($books[3]->id);
        $users[1]->wishlistedBooks()->attach($books[0]->id);
        $users[2]->wishlistedBooks()->attach($books[4]->id);
        $users[3]->wishlistedBooks()->attach($books[5]->id);
        $users[4]->wishlistedBooks()->attach($books[0]->id);

        // Swap Requests
        SwapRequest::create([
            'requester_user_id' => $users[1]->id,
            'owner_user_id' => $users[0]->id,
            'requested_book_id' => $books[0]->id,
            'offered_book_id' => $books[1]->id,
            'message' => 'I\'d love to swap my Atomic Habits for your Great Gatsby!',
            'status' => 'pending',
            'requested_at' => now()->subDays(2),
        ]);
        SwapRequest::create([
            'requester_user_id' => $users[2]->id,
            'owner_user_id' => $users[3]->id,
            'requested_book_id' => $books[3]->id,
            'offered_book_id' => $books[2]->id,
            'message' => 'Would you swap Sapiens for my copy of Dune?',
            'status' => 'accepted',
            'requested_at' => now()->subDays(5),
            'responded_at' => now()->subDays(3),
        ]);
        SwapRequest::create([
            'requester_user_id' => $users[4]->id,
            'owner_user_id' => $users[0]->id,
            'requested_book_id' => $books[5]->id,
            'message' => 'I\'m interested in your Harry Potter book. Can we arrange a swap?',
            'status' => 'pending',
            'requested_at' => now()->subDay(),
        ]);
    }
}
