<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class UploadHelper
{
    public function deleteFile(string $fileName = null): bool
    {
        if (file_exists(public_path('storage/' . $fileName))) {
            return @unlink(public_path('storage/' . $fileName));
        }
        return 'File not found';
    }

    /**
     * @param UploadedFile $uploadedFile
     * @param string $name
     * @param string $folder
     * @return array
     */
    public function uploadFile(UploadedFile $uploadedFile, string $name, string $folder)
    {
        $timeStamp = Carbon::now()->timestamp;
        $fileName = $name . '_' . $timeStamp . '_' . uniqId();

        $fileName = $fileName . "." . $uploadedFile->getClientOriginalExtension();

        $path = Storage::disk('public')->putFileAs($folder, $uploadedFile, $fileName);

        return $folder . "/" . $fileName;
    }

}
