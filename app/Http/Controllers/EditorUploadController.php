<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EditorUploadController extends Controller
{
    /**
     * CKEditor image upload (admin only, see the route middleware).
     * Only real images are accepted and the stored name is generated, never taken from the client.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'upload' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);

        $file = $request->file('upload');

        $file_name = Str::random(20) . '_' . time() . '.' . $file->guessExtension();

        $file->storeAs('images/articles', $file_name, 'public_files');

        $function = (int) $request->CKEditorFuncNum;

        $url = asset('images/articles/' . $file_name);

        return response("<script>window.parent.CKEDITOR.tools.callFunction({$function}, " . json_encode($url) . ", 'فایل به درستی آپلود شد')</script>");
    }
}
