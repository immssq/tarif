<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class FroalaController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function upload_file(Request $request)
    {
        // Allowed extentions.
        $allowedExts = array("txt", "pdf", "doc","docx");

        // Get filename.
        $temp = explode(".",$request->file('file')->getClientOriginalName());

        // Get extension.
        $extension = end($temp);

        // Validate uploaded files.
        // Do not use $_FILES["file"]["type"] as it can be easily forged.
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo,$request->file('file')->getPathName());

        if (in_array($extension, $allowedExts)) {
        // Generate new random name.
        $name = sha1(microtime()) . "." . $extension;

        // Save file in the uploads folder.
        move_uploaded_file($request->file('file')->getPathName(),public_path('/uploaded_files/froala/') . $name);

        // Generate response.
        $response = (object) array('link'=>url('/uploaded_files/froala/'.$name));
        echo stripslashes(json_encode($response));
        }
    }

    public function upload_image(Request $request)
    {
        // Allowed extentions.
        $allowedExts = array("gif", "jpeg", "jpg", "png", "blob");

        // Get filename.
        $temp = explode(".", $request->file('img')->getClientOriginalName());

        // Get extension.
        $extension = end($temp);

        // An image check is being done in the editor but it is best to
        // check that again on the server side.
        // Do not use $_FILES["file"]["type"] as it can be easily forged.
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo,$request->file('img')->getPathName());

        if ((($mime == "image/gif")
        || ($mime == "image/jpeg")
        || ($mime == "image/pjpeg")
        || ($mime == "image/x-png")
        || ($mime == "image/png"))
        && in_array(strtolower($extension), $allowedExts)) {
        // Generate new random name.
        $name = sha1(microtime()) . "." . $extension;

        // Save file in the uploads folder.
        move_uploaded_file($request->file('img')->getPathName(), public_path('/uploaded_images/froala/') . $name);

        // Generate response.
        $response = (object) array('link'=>url('/uploaded_images/froala/'.$name));
        echo stripslashes(json_encode($response));
    }
}
}
