<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    // Display a listing of books with pagination
    public function index(): JsonResponse
    {
        $books = Book::paginate(4);
        
        return response()->json([
            'success' => true,
            'data' => $books->items(),
            'pagination' => [
                'current_page' => $books->currentPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
                'last_page' => $books->lastPage(),
                'has_more_pages' => $books->hasMorePages()
            ]
        ]);
    }

    // Store a newly created book
    public function store(Request $request): JsonResponse
    {
        // Debug: Log the incoming request
        \Log::info('Request data:', $request->all());
        
        try {
            $validated = $request->validate([
                'book_name' => 'required|string|max:150',
                'description' => 'required|string',
                'author' => 'required|string|max:150',
                'published_date' => 'required|date'
            ]);

            // Check for duplicate book name and author combination
            $existingBook = Book::where('book_name', $validated['book_name'])
                            ->where('author', $validated['author'])
                            ->first();

            if ($existingBook) {
                return response()->json([
                    'success' => false,
                    'message' => 'A book with this name and author already exists.'
                ], 422);
            }

            $book = Book::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Book created successfully',
                'data' => $book
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
                'request_data' => $request->all()  // Debug info
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Display the specified book
    public function show(Book $book): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $book
        ]);
    }

    // Update the specified book (only description)
    public function update(Request $request, Book $book): JsonResponse
    {
        try {
            $validated = $request->validate([
                'description' => 'required|string'
            ]);

            $book->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Book updated successfully',
                'data' => $book->fresh()
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    // Remove the specified book
    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully'
        ]);
    }

    // Search books by title or description
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $books = Book::where('book_name', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%")
                    ->paginate(4);

        return response()->json([
            'success' => true,
            'data' => $books->items(),
            'pagination' => [
                'current_page' => $books->currentPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
                'last_page' => $books->lastPage(),
                'has_more_pages' => $books->hasMorePages()
            ],
            'search_query' => $query
        ]);
    }
}