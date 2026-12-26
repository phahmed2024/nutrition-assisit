<?php

namespace App\Ai\Tools;

use App\Services\Ai\Tools\SearchDietCatalogTool;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class SearchDietCatalogAiTool implements Tool
{
    public function __construct(
        protected SearchDietCatalogTool $catalogTool,
    ) {}

    public function description(): string
    {
        return $this->catalogTool->description();
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'plan_type' => $schema->string()->description('exchange_lists or macro_nutrients')->required(),
            'query' => $schema->string()->description('Optional name or Arabic name filter'),
            'food_category_id' => $schema->integer()->description('Optional food_category_id filter'),
            'limit' => $schema->integer()->description('Max items to return (1..50)'),
        ];
    }

    public function handle(Request $request): string
    {
        $result = $this->catalogTool->handle([
            'plan_type' => $request['plan_type'] ?? 'exchange_lists',
            'query' => $request['query'] ?? null,
            'food_category_id' => $request['food_category_id'] ?? null,
            'limit' => $request['limit'] ?? 20,
        ]);

        return json_encode($result, JSON_UNESCAPED_UNICODE) ?: '{}';
    }
}
