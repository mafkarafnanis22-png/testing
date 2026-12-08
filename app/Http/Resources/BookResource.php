<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'isbn'          => $this->isbn,
            'stock'         => $this->stock,
            'year_published'=> $this->year_published,
            'publisher'     => $this->publisher,
            'description'   => $this->description,
            'category'      => [
                'id'        => $this->category?->id,
                'name'      => $this->category?->name,
            ],
            'author'        => [
                'id'        => $this->author?->id,
                'name'      => $this->author?->name,
            ],
            'created_at'    => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'    => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
