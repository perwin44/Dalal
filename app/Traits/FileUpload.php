<?php

namespace App\Traits;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

trait FileUpload {

        function saveImage($file, $folder)
    {
        $folder = 'storage/' . $folder;
        if (!file_exists($folder)) {
            File::makeDirectory($folder, $mode = 0777, true, true);
        }

        $file_extension = strtolower($file->getClientOriginalExtension());
        $file_name = time() . rand();

        if ($file_extension === 'svg') {
            $folder = preg_replace('/^storage\//', '', rtrim($folder, '/'));
            $file_path = $file->storeAs($folder, $file_name . '.svg', ['disk' => 'public']);
            return "storage/$file_path";
        }

        $file_base_64 = base64_encode(file_get_contents($file->path()));
        $file_decoded = base64_decode($file_base_64);
        $imagejpg = imagecreatefromstring($file_decoded);

        $file_path = $folder . '/' . $file_name . '.webp';
        imagepalettetotruecolor($imagejpg);
        $image = imagewebp($imagejpg, $file_path);

        return $file_path;
    }


    function uploadFile(UploadedFile $file, string $dir = "uploads", string $disk = "public") : ?string
    {
        // Validate disk type
        if(!in_array($disk, ['public', 'local'])) {
            throw new Exception("Invalid disk type. Must be either 'public' or 'local'");
        }

        // Handel file upload
        try {
            $fileName = uniqid().'.'.$file->getClientOriginalExtension();
            $file->storeAs($dir, $fileName, $disk);
            return "/$dir/$fileName";
        } catch (\Throwable $th) {
            throw $th;
        }

        return null;
    }

    function deleteFile(string $path, string $disk = "public") : bool
    {
        if(!in_array($disk, ['public', 'local'])) {
            throw new Exception("Invalid disk type. Must be either 'public' or 'local'");
        }

        if($disk == "public") {
            if(File::exists(public_path($path))) {
                File::delete(public_path($path));
                return true;
            }
        }else {
            if(File::exists(storage_path('app/private/'.$path))) {
                File::delete(storage_path('app/private/'.$path));
                return true;
            }
        }

        return false;
    }

    public function uploadMultiImage(Request $request, $inputName, $path)
    {
        $imagePaths = [];
        
        if($request->hasFile($inputName)){

            $images = $request->{$inputName};

            foreach($images as $image){

                $ext = $image->getClientOriginalExtension();
                $imageName = 'media_'.uniqid().'.'.$ext;

                $image->move(public_path($path), $imageName);

                $imagePaths[] =  $path.'/'.$imageName;
            }

            return $imagePaths;
       }
    }
    
}
