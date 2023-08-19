<?php 
namespace App\Http\Helpers;
use Illuminate\Support\Facades\File;

class FileManipulation{

    public function getFileName($file, $identifier){
        $originalNamaFile = $file->getClientOriginalName();
        $namaFile = date("Ymd_His") . '-'.$identifier.'-' . $originalNamaFile;

        return $namaFile;
    }

    public function upload($file, $fileName, $path){
        $file->move(public_path().$path, $fileName);
    }

    public function delete($fileName, $path){
        $deletedTargetPath = public_path().$path.$fileName;
        if(File::exists($deletedTargetPath)){
            File::delete($deletedTargetPath);
        }
    }

    public function update($file, $oldFileName, $newFileName, $path){
        $this->delete($oldFileName, $path);
        $this->upload($file, $newFileName, $path);
    }

}

?>