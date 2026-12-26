<?php

namespace App\Ai\Agents;

use App\Ai\Tools\SearchDietCatalogAiTool;
use App\Services\Ai\Tools\SearchDietCatalogTool;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;

class DietPlanAgent implements Agent, HasTools, HasStructuredOutput
{
    use Promptable;

    public function __construct(
        protected string $planType = 'macro_nutrients',
        protected string $entryType = 'all_days',
        protected ?int $theraputicDietId = null,
        protected float $targetCal = 1800,
        protected ?array $servingCounts = null,
    ) {}

    public function instructions(): string
    {
        return 'You are a clinical nutrition assistant. Always call the catalog search tool first and use ONLY returned item_id and dose_form_id values. '
            . 'Set day_no to 0 for all_days or 1..7 for specific_days, and meal_id to 1..5.';
    }

    public function tools(): iterable
    {
        return [
            new SearchDietCatalogAiTool(app(SearchDietCatalogTool::class)),
        ];
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'type' => $schema->string()->required(),
            'entry_type' => $schema->string()->required(),
            'theraputic_diet_id' => $schema->integer(),
            'target_cal' => $schema->number()->required(),
            'entries' => $schema->array()->items(
                $schema->object([
                    'item_id' => $schema->integer()->required(),
                    'dose_form_id' => $schema->integer()->required(),
                    'quant' => $schema->number()->required(),
                    'meal_id' => $schema->integer()->required(),
                    'day_no' => $schema->integer()->required(),
                ])
            )->required(),
            'meal_notes' => $schema->object(),
        ];
    }
}
