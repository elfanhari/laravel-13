<?php

namespace App\Ai\Tools;

use App\Models\Product;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class ListProductTool implements Tool
{
  /**
   * Get the description of the tool's purpose.
   */
  public function description(): Stringable|string
  {
    return 'List all the products available in the store or filter them based on category name.';
  }

  /**
   * Execute the tool.
   */
  public function handle(Request $request): Stringable|string
  {
    $category = $validated['category'] ?? null;

    $products = Product::when($category, function ($query) use ($category) {
      $query->whereHas('category', function ($query) use ($category) {
        $query->where('name', $category);
      });
    })->with('category')->get();

    return $products;
  }

  /**
   * Get the tool's schema definition.
   */
  public function schema(JsonSchema $schema): array
  {
    return [
      'value' => $schema->string()->required(),
    ];
  }
}
