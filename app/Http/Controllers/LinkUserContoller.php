<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Link;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LinkUserContoller extends Controller
{
    public function index(Request $request)
    {
        $search = $request->q;

        $links = Link::where('user_id', auth()->id())
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('back_half_link', 'like', "%{$search}%")
                        ->orWhere('original_url', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        $users = User::where('id', '!=', auth()->id())
            ->when($search, function ($query) use ($search) {
                $query->where('email', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('page.link.index', compact('links', 'users', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('page.link.create_or_update');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'original_url' => [
                'required',
                'regex:/^([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}(\/.*)?$/'
            ],
            'back_half_link' => 'nullable|alpha_num|min:4|max:20|unique:links,back_half_link',
            'title' => 'nullable|string|max:255',
        ], [
            'original_url.required' => 'Please enter a URL.',
            'original_url.regex' => 'URL format must be like https://example.com/my-long-url',
            'back_half_link.unique' => 'This short link is already taken.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        $userId = $request->user_id;

        $url = trim($request->original_url);
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'http://' . $url;
        }
        $host = parse_url($url, PHP_URL_HOST);
        $back_half_link = $request->back_half_link ?? $this->generateShortCode(7);
        $link = Link::create([
            'user_id' => $userId,
            'original_url' => $url,
            'back_half_link' => $back_half_link,
            'title' => $host
        ]);

        return redirect()->route('links.index')->with('success', 'Link created successfully!');
    }
    /**
     * Display the specified resource.
     */
    public function show() {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, Request $group)
    {
        $data = Link::query()->where('id', '=', $id)->first();
        return view('page.link.create_or_update', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        $url = trim($request->original_url);
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'http://' . $url;
        }
        $host = parse_url($url, PHP_URL_HOST);
        $back_half_link = $request->back_half_link ?? $this->generateShortCode(7);
        $link = Link::where('id', $id)
            ->update([
                'back_half_link' => $back_half_link,
                'title' => $request->original_url ?? $host
            ]);
        return redirect()->route('links.index')->with('success', 'Link updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $link = Link::where('id', $id)->first();
        if ($link) {
            $link->delete();
            return redirect()->route('links.index')->with('success', 'Link deleted successfully!');
        }
    }

    public function detailUser($id, Request $request)
    {
        $search = $request->q;
        $links = Link::where('id', '!=', auth()->id())
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('back_half_link', 'like', "%{$search}%")
                        ->orWhere('original_url', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();
        return view('page.link.detail', compact('links', 'search'));
    }

    public function redirectShortUrl($code)
    {
        $link = Link::where('back_half_link', $code)->first();
        if (!$link) {
            abort(404);
        }
        return redirect()->away($link->original_url);
    }

    private function generateShortCode($length = 7)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $shortCode = '';
        for ($i = 0; $i < $length; $i++) {
            $shortCode .= $characters[rand(0, strlen($characters) - 1)];
        }

        if (Link::where('back_half_link', $shortCode)->exists()) {
            return $this->generateShortCode($length);
        }

        return $shortCode;
    }
}
