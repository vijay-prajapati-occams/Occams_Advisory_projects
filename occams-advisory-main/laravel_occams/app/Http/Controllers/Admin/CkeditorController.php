<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CkeditorController extends Controller
{
    public function upload(Request $request)
    {
        $callback = $request->input('CKEditorFuncNum');
        $file = $request->file('upload');

        if (!$file || !$file->isValid()) {
            return $this->ckeditorResponse($callback, '', 'No image was uploaded.');
        }

        $validator = validator(
            ['upload' => $file],
            ['upload' => 'required|image|max:5120']
        );

        if ($validator->fails()) {
            return $this->ckeditorResponse($callback, '', $validator->errors()->first('upload'));
        }

        $path = $file->store('uploads/ckeditor', config('filesystems.default', 'local'));
        $url = asset($path);

        return $this->ckeditorResponse($callback, $url, 'Image uploaded successfully.');
    }

    private function ckeditorResponse($callback, $url, $message)
    {
        if ($callback) {
            $script = sprintf(
                '<script>window.parent.CKEDITOR.tools.callFunction(%s, %s, %s);</script>',
                json_encode((int) $callback),
                json_encode($url),
                json_encode($message)
            );

            return response($script, 200)->header('Content-Type', 'text/html; charset=utf-8');
        }

        return response()->json([
            'uploaded' => $url ? 1 : 0,
            'url' => $url,
            'message' => $message,
        ]);
    }
}
