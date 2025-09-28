<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaController extends Controller
{
    // attach media to specific model instance
   public function upload(Request $request, $model, $id)
   {
       $upload = app('App\\Models\\'.$model)::find($id);
       $upload->addMedia($request->file)->toMediaCollection('default','local');
       return 'success';
   }
// download media
    public function download(Media $mediaItem)
    {
        return $mediaItem;
    }
// delete specific media
    public function destroy(Media $mediaItem)
    {
        $mediaItem->delete();
        return 'success';

    }
// get specific instance all media
    public function index(){
       $pro = Project::find(1);
        return $pro->getMedia();

    }
}
