<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post_Tag;

class Post_TController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $post_tagss = Post_Tag::All();
        return view('admin.php', compact('post_tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('post_tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Post_Tag::create($request->validate(['post_id=>required','tag_id=>required']));
        return redirect()->route('post_tags.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $post_tags = Post_Tag::find($id);
        return view('post_tags.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post_Tag $post_tags)
    {

        return view('post_tags.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  Post_Tag $post_tags)
    {
        $validated = $request->validate(['name=>required|string|max:15']);
        $validated['completed'] = $request->has('completed');

        $post_tags->update($validated);
        return redirect()->route('post_tags.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post_Tag $post_tags)
    {
        $post_tags->delete();
        return redirect()->route('post_tags.index');
    }
}
