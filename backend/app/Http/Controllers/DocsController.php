<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DocsController extends Controller
{
    public function index()
    {
        $apiDocPath = base_path('docs/API.md');

        if (!File::exists($apiDocPath)) {
            abort(404, 'API documentation not found');
        }

        $content = File::get($apiDocPath);

        return view('docs.index', [
            'content' => $content,
            'title' => 'Laravel Blog API Documentation'
        ]);
    }

    public function postman()
    {
        $collectionPath = base_path('docs/Laravel-Blog-API.postman_collection.json');

        if (!File::exists($collectionPath)) {
            abort(404, 'Postman collection not found');
        }

        $collection = json_decode(File::get($collectionPath), true);

        return view('docs.postman', [
            'collection' => $collection,
            'title' => 'Postman Collection - Laravel Blog API'
        ]);
    }
}
