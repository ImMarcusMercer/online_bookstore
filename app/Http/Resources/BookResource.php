<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'isbn' => $this->isbn,
            'title' => $this->title,
            'author' => $this->author,
            'publisher' => $this->when(isset($this->publisher), $this->publisher),
            'format' => $this->when(isset($this->format), $this->format),
            'price' => (float) $this->price,
            'stock_quantity' => (int) $this->stock_quantity,
            'published_at' => $this->when(isset($this->published_at), optional($this->published_at)->toDateString()),
            'description' => $this->when($request->routeIs('books.show') || $request->is('api/books/*'), $this->description),
            'category' => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}
