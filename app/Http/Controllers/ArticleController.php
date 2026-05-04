<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index() {
        $articles = Article::latest()->paginate(6);
        return view('articles', compact('articles'));
    }

    public function create() { return view('articles.create'); }

    public function store(Request $request) {
        $request->validate(['title' => 'required', 'desc' => 'required']);
        Article::create($request->all());
        return redirect()->route('articles.index')->with('success', 'Berhasil!');
    }

    public function edit($id) {
        $article = Article::findOrFail($id);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, $id) {
        $article = Article::findOrFail($id);
        $article->update($request->all());
        return redirect()->route('articles.index')->with('success', 'Updated!');
    }

    public function destroy($id) {
        Article::destroy($id);
        return redirect()->route('articles.index')->with('success', 'Deleted!');
    }
}