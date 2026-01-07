<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    // Method to fetch data from API
    public function index(): View
    {
        $response = Http::get('https://jsonplaceholder.typicode.com/users');
        $data = $response->json();

        return view('form', ['users' => $data]);
    }

    // Method to query authors from database
    public function getAuthors()
    {
        $authors = DB::table('authors')->where('author_name', 'Dr. Jimmy Koepp')->get();
        dd($authors);
    }

    // Method to create/insert author
    public function createAuthor()
    {
        DB::table('authors')->insert([
            'author_id' => 'A001',
            'author_name' => 'John Doe',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Author created successfully!');
    }
}
