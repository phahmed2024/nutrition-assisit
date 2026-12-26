<?php

namespace App\Services\Ai\Tools;

use App\Models\ExchangeListItem;
use App\Models\Food;

class SearchDietCatalogTool
{
    public function name(): string
    {
        return 'search_diet_catalog';
    }

    public function description(): string
    {
        return 'Search approved items from the database for either "exchange_lists" or "macro_nutrients". Always use returned id and dose_form_id values.';
    }

    /**
     * @param  array{
     *     plan_type: string,
     *     query?: string|null,
     *     food_category_id?: int|null,
     *     limit?: int|null
     * }  $arguments
     * @return array<string, mixed>
     */
    public function handle(array $arguments): array
    {
        $planType = $arguments['plan_type'] ?? 'exchange_lists';
        $search = trim((string) ($arguments['query'] ?? ''));
        $categoryId = isset($arguments['food_category_id']) ? (int) $arguments['food_category_id'] : null;
        $limit = min(max((int) ($arguments['limit'] ?? 20), 1), 50);

        if ($planType === 'macro_nutrients') {
            $foods = Food::query()
                ->with(['foodDoses.doseForm', 'foodCategory'])
                ->when($categoryId, fn ($q) => $q->where('food_category_id', $categoryId))
                ->when($search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('ar_name', 'like', "%{$search}%");
                    });
                })
                ->limit($limit)
                ->get();

            return [
                'plan_type' => 'macro_nutrients',
                'items' => $foods->map(function (Food $food) {
                    return [
                        'id' => $food->id,
                        'name' => $food->name,
                        'ar_name' => $food->ar_name,
                        'food_category_id' => $food->food_category_id,
                        'category_name' => $food->foodCategory?->name,
                        'per_100g' => [
                            'energy_kcal' => (float) ($food->energy_kcal ?? 0),
                            'carbohydrates_g' => (float) ($food->carbohydrates_g ?? 0),
                            'protein_g' => (float) ($food->protein_g ?? 0),
                            'fat_g' => (float) ($food->fat_g ?? 0),
                            'fiber_g' => (float) ($food->fiber_g ?? 0),
                        ],
                        'doses' => $food->foodDoses->map(fn ($dose) => [
                            'dose_form_id' => (int) $dose->dose_form_id,
                            'amount' => (float) ($dose->amount ?? 1),
                            'dose_form_name' => $dose->doseForm?->name,
                            'dose_form_ar_name' => $dose->doseForm?->ar_name,
                        ])->values()->all(),
                    ];
                })->values()->all(),
            ];
        }

        $exchangeItems = ExchangeListItem::query()
            ->with(['exchangeListItemDoses.doseForm', 'foodCategory'])
            ->when($categoryId, fn ($q) => $q->where('food_category_id', $categoryId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('ar_name', 'like', "%{$search}%");
                });
            })
            ->limit($limit)
            ->get();

        return [
            'plan_type' => 'exchange_lists',
            'items' => $exchangeItems->map(function (ExchangeListItem $item) {
                $cat = $item->foodCategory;

                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'ar_name' => $item->ar_name,
                    'food_category_id' => $item->food_category_id,
                    'category_name' => $cat?->name,
                    'serving_factors' => [
                        'serv_calories' => (float) ($cat?->serv_calories ?? $item->energy_kcal ?? 0),
                        'carb_factor' => (float) ($cat?->carb_factor ?? $item->carbohydrates_g ?? 0),
                        'protein_factor' => (float) ($cat?->protein_factor ?? $item->protein_g ?? 0),
                        'fat_factor' => (float) ($cat?->fat_factor ?? $item->fat_g ?? 0),
                        'fiber_factor' => (float) ($cat?->fiber_factor ?? $item->fiber_g ?? 0),
                    ],
                    'servings' => [
                        'starch_serv_count' => (float) ($item->starch_serv_count ?? 0),
                        'veg_serv_count' => (float) ($item->veg_serv_count ?? 0),
                        'fruits_serv_count' => (float) ($item->fruits_serv_count ?? 0),
                        'legumes_serv_count' => (float) ($item->legumes_serv_count ?? 0),
                        'meat_serv_count' => (float) ($item->meat_serv_count ?? 0),
                        'milk_serv_count' => (float) ($item->milk_serv_count ?? 0),
                        'fat_serv_count' => (float) ($item->fat_serv_count ?? 0),
                    ],
                    'doses' => $item->exchangeListItemDoses->map(fn ($dose) => [
                        'dose_form_id' => (int) $dose->dose_form_id,
                        'amount' => (float) ($dose->amount ?? 1),
                        'dose_form_name' => $dose->doseForm?->name,
                        'dose_form_ar_name' => $dose->doseForm?->ar_name,
                    ])->values()->all(),
                ];
            })->values()->all(),
        ];
    }
}
