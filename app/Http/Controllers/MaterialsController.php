<?php

namespace App\Http\Controllers;

use App\Models\Folder;

class MaterialsController extends Controller
{
    public function adminMaterialsView()
    {
        $folders = Folder::with('files')->latest()->paginate(5);
        return view('pages.admin.materials', compact('folders'));
    }
}
