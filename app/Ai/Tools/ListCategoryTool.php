<?php

namespace App\Ai\Tools;

use App\Models\Category;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class ListCategoryTool implements Tool
{
  /**
   * Get the description of the tool's purpose.
   */
  public function description(): Stringable|string
  {
    return 'Product category';
  }

  /**
   * Execute the tool.
   */
  public function handle(Request $request): Stringable|string
  {
    $cateogry = Category::with('products')->get();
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
