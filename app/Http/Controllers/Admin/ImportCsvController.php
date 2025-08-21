<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\YourModel; // Импортируйте вашу модель

class ImportCsvController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        if (($handle = fopen($path, 'r')) !== false) {
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                YourModel::create([
                    'name' => $data[0],
                    'height' => $data[1],
                    'weight' => $data[2],
                    'breast' => $data[3],
                    'age' => $data[4],
                    'nationality' => $data[5],
                    'city' => $data[6],
                    'services' => $data[7],
                    'price' => $data[8],
                    'address' => $data[9],
                    'additional_info' => $data[10],
                    'phone' => $data[11],
                    'photo_url' => $data[12],
                ]);
            }
            fclose($handle);
        }

        return redirect()->back()->with('success', 'Данные успешно импортированы.');
    }
}