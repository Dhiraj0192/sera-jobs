<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function editorFileUpload(Request $request)
	{
		//return 'hi';
	    if($request->hasFile('upload')) {

	        //get filename with extension
	        $file = $request->file('upload');
	   		$extension = $file->getClientOriginalExtension();
	   		$name = $file->getClientOriginalName();

	   		$originalName = pathinfo($name, PATHINFO_FILENAME);

	        //filename to store
	        $fullName = Str::slug($originalName). '-' .time() . '-' . mt_rand(). '.' . strtolower($extension);
	   
	        //Upload File
	        $disk = 'uploads';
	        $folder = 'files';

        	$uploadedFile = $file->storeAs($folder, $fullName, $disk);
	 
	        $CKEditorFuncNum = $request->input('CKEditorFuncNum');
	        $url = Storage::url($uploadedFile); 
	        $msg = 'Image Successfully Uploaded'; 
	        $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
	          
	        // Render HTML output 
	        @header('Content-type: text/html; charset=utf-8'); 
	        echo $response;
	    }
	}
}
