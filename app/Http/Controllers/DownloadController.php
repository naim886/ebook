<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DownloadToken;

class DownloadController extends Controller
{
    public function show($token)
    {
        $download = DownloadToken::where('token', $token)->firstOrFail();
        if ($download->expires_at && $download->expires_at->isPast()) {
            abort(410, 'Link expired');
        }

        $book = $download->book;
        return view('download', compact('book','download'));
    }
}
