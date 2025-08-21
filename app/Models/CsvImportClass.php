<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Если первая строка в файле является заголовком
use App\Models\Listing; 
use Illuminate\Support\Facades\Log; // Не забудьте импортировать класс Log

class CsvImportClass implements ToModel, WithHeadingRow
{
    /**
     * Метод для обработки каждой строки файла.
     *
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Проверяем, существует ли уже запись с таким же именем
        $existingListing = Listing::where('listing_name', $row['listing_name'])->first();

        if ($existingListing) {
            return null; // Пропустить, если запись уже существует
        }

		  $photoUrl = 'https://rlyrzm-qyz9dar.com' . $row['listing_featured_photo'];
        $photoPath = 'uploads/listing_featured_photos/' . basename($photoUrl);

        // Загрузка изображения
        if (file_put_contents(public_path($photoPath), file_get_contents($photoUrl))) {
            // Создаем новую запись
            return new Listing([
                'listing_name' => $row['listing_name'],
                'listing_slug' => \Str::slug($row['listing_name']),
                'listing_description' => $row['listing_description'],
                'listing_phone' => $row['listing_phone'],
                'listing_type' => $row['listing_type'] ?? 'Girl',
                'outside_1_hour_price' => 30000,
                'listing_featured_photo' => basename($photoUrl), // Сохраняем путь к загруженному фото
                'user_id' => $row['user_id'] ?? 1,
                'admin_id' => $row['admin_id'] ?? 0,
                'listing_location_id' => $row['listing_location_id'] ?? 12,
                'listing_age_id' => $row['listing_age_id'] ?? 2,
                'listing_status' => $row['listing_status'] ?? 'Active',
                'is_featured' => $row['is_featured'] ?? 'Yes',
                'is_vip' => $row['is_vip'] ?? 'Yes',
            ]);
        } else {
            // Обработка ошибок загрузки
            Log::error('Не удалось загрузить фото: ' . $photoUrl);
            return null; // Пропустить, если загрузка не удалась
        }
    }
}
