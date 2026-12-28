<?php

namespace App\Services\Ai\Tools;

use App\Models\ExchangeListItem;
use App\Models\Food;

class SearchDietCatalogTool
{
    public function description(): string
    {
        return 'Search approved diet catalog items (exchange list items or foods) along with their valid dose forms.';
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    public function handle(array $arguments = []): array
    {
        $planType = ($arguments['plan_type'] ?? 'exchange_lists') === 'macro_nutrients'
            ? 'macro_nutrients'
            : 'exchange_lists';

        $search = trim((string) ($arguments['query'] ?? ''));
        $foodCategoryId = isset($arguments['food_category_id']) && $arguments['food_category_id'] !== ''
            ? (int) $arguments['food_category_id']
            : null;

        $limit = max(1, min(50, (int) ($arguments['limit'] ?? 20)));

        if ($planType === 'exchange_lists') {
            $query = ExchangeListItem::query()
                ->with(['foodCategory', 'exchangeListItemDoses.doseForm']);

            if ($foodCategoryId) {
                $query->where('food_category_id', $foodCategoryId);
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('ar_name', 'like', "%{$search}%");
                });
            }

            $items = $query->limit($limit)->get()->map(function ($item) {
                return [
                    'item_id' => $item->id,
                    'name' => $item->name,
                    'ar_name' => $item->ar_name,
                    'food_category_id' => $item->food_category_id,
                    'category_name' => $item->foodCategory?->name,
                    'doses' => $item->exchangeListItemDoses->map(function ($dose) {
                        return [
                            'dose_form_id' => $dose->dose_form_id,
                            'dose_name' => $dose->doseForm?->name,
                            'amount' => $dose->amount,
                        ];
                    })->values()->all(),
                ];
            })->values()->all();

            return ['items' => $items];
        }

        $query = Food::query()
            ->with(['foodCategory', 'foodDoses.doseForm']);

        if ($foodCategoryId) {
            $query->where('food_category_id', $foodCategoryId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('ar_name', 'like', "%{$search}%");
            });
        }

        $items = $query->limit($limit)->get()->map(function ($food) {
            return [
                'item_id' => $food->id,
                'name' => $food->name,
                'ar_name' => $food->ar_name,
                'food_category_id' => $food->food_category_id,
                'category_name' => $food->foodCategory?->name,
                'energy_kcal' => $food->energy_kcal,
                'carbohydrates_g' => $food->carbohydrates_g,
                'protein_g' => $food->protein_g,
                'fat_g' => $food->fat_g,
                'fiber_g' => $food->fiber_g,
                'doses' => $food->foodDoses->map(function ($dose) {
                    return [
                        'dose_form_id' => $dose->dose_form_id,
                        'dose_name' => $dose->doseForm?->name,
                        'amount' => $dose->amount,
                    ];
                })->values()->all(),
            ];
        })->values()->all();

        return ['items' => $items];
    }
}
