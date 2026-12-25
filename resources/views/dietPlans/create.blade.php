@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';
@endphp

@extends($layout)

@section('content')

    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded-lg">
        <h2 class="text-2xl font-bold mb-6">Create Diet Plan - Step 1: Select Plan Type</h2>

        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('dietPlans.storeToStep1') }}" id="dietPlanForm">
            @csrf
            <input type="hidden" name="visit_id" value="{{ $visit->id }}">

            <!-- Diet Plan Methodology Selection -->
            <div class="mb-8">
                <label class="block text-lg font-semibold text-gray-700 mb-4">
                    Choose Diet Plan Methodology
                </label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Macro Nutrients Option -->
                    <div class="border rounded-lg p-6 cursor-pointer transition-all hover:shadow-lg
                        {{ old('type', 'macro_nutrients') == 'macro_nutrients' ? 'border-blue-500 bg-blue-50 shadow-md' : 'border-gray-300 hover:border-blue-300' }}"
                        onclick="selectMethodology('macro_nutrients')">
                        <div class="flex items-start">
                            <input type="radio" name="type" id="methodology_macro" value="macro_nutrients"
                                class="mt-1 h-4 w-4 text-blue-600"
                                {{ old('type', 'macro_nutrients') == 'macro_nutrients' ? 'checked' : '' }}
                                onchange="selectMethodology('macro_nutrients')">
                            <div class="ml-3">
                                <label for="methodology_macro" class="font-semibold text-gray-800 text-lg cursor-pointer">
                                    Macro Nutrients
                                </label>
                                <p class="text-sm text-gray-600 mt-1">
                                    Plan based on macronutrient percentages (Protein, Carbs, Fats)
                                </p>
                                {{-- <ul class="mt-3 text-sm text-gray-600 space-y-1">
                                    <li>✓ Track protein, carbohydrates, and fats</li>
                                    <li>✓ Percentage-based distribution</li>
                                    <li>✓ Ideal for fitness and body composition goals</li>
                                    <li>✓ Detailed nutrient tracking</li>
                                </ul> --}}
                                {{-- <div class="mt-3 p-2 bg-blue-100 rounded text-xs text-blue-700">
                                    Set specific macro ratios for each meal
                                </div> --}}
                            </div>
                        </div>
                    </div>

                    <!-- Exchange Lists Option -->
                    <div class="border rounded-lg p-6 cursor-pointer transition-all hover:shadow-lg
                        {{ old('type') == 'exchange_lists' ? 'border-green-500 bg-green-50 shadow-md' : 'border-gray-300 hover:border-blue-300' }}"
                        onclick="selectMethodology('exchange_lists')">
                        <div class="flex items-start">
                            <input type="radio" name="type" id="methodology_exchange" value="exchange_lists"
                                class="mt-1 h-4 w-4 text-green-600"
                                {{ old('type') == 'exchange_lists' ? 'checked' : '' }}
                                onchange="selectMethodology('exchange_lists')">
                            <div class="ml-3">
                                <label for="methodology_exchange" class="font-semibold text-gray-800 text-lg cursor-pointer">
                                    Exchange Lists
                                </label>
                                <p class="text-sm text-gray-600 mt-1">
                                    Plan based on food exchange lists (Starches, Fruits, Meats, etc.)
                                </p>
                                {{-- <ul class="mt-3 text-sm text-gray-600 space-y-1">
                                    <li>✓ Exchange-based meal planning</li>
                                    <li>✓ Food group categorization</li>
                                    <li>✓ Ideal for diabetes and weight management</li>
                                    <li>✓ Simple food substitutions</li>
                                </ul> --}}
                                {{-- <div class="mt-3 p-2 bg-green-100 rounded text-xs text-green-700">
                                    Exchange foods within the same food group
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                @error('type')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Diet Plan Type Selection (Entry Type) -->
            <div class="mb-8">
                <label class="block text-lg font-semibold text-gray-700 mb-4">
                    Choose Your Diet Plan Schedule
                </label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- All Days Option -->
                    <div class="border rounded-lg p-6 cursor-pointer transition-all hover:shadow-lg
                        {{ old('entry_type', 'all_days') == 'all_days' ? 'border-blue-500 bg-blue-50 shadow-md' : 'border-gray-300 hover:border-blue-300' }}"
                        onclick="selectPlanType('all_days')">
                        <div class="flex items-start">
                            <input type="radio" name="entry_type" id="type_all_days" value="all_days"
                                class="mt-1 h-4 w-4 text-blue-600"
                                {{ old('entry_type', 'all_days') == 'all_days' ? 'checked' : '' }}
                                onchange="selectPlanType('all_days')">
                            <div class="ml-3">
                                <label for="type_all_days" class="font-semibold text-gray-800 text-lg cursor-pointer">
                                    All Week Days
                                </label>
                                <p class="text-sm text-gray-600 mt-1">
                                    Same meal plan applies to all 7 days of the week
                                </p>
                                {{-- <ul class="mt-3 text-sm text-gray-600 space-y-1">
                                    <li>✓ Simple and consistent</li>
                                    <li>✓ One set of foods for the entire week</li>
                                    <li>✓ Quick to set up</li>
                                    <li>✓ Ideal for standard meal plans</li>
                                </ul> --}}
                                {{-- <div class="mt-3 p-2 bg-blue-100 rounded text-xs text-blue-700">
                                    Foods added will apply to every day of the week
                                </div> --}}
                            </div>
                        </div>
                    </div>

                    <!-- Specific Days Option -->
                    <div class="border rounded-lg p-6 cursor-pointer transition-all hover:shadow-lg
                        {{ old('entry_type') == 'specific_days' ? 'border-purple-500 bg-purple-50 shadow-md' : 'border-gray-300 hover:border-blue-300' }}"
                        onclick="selectPlanType('specific_days')">
                        <div class="flex items-start">
                            <input type="radio" name="entry_type" id="type_specific_days" value="specific_days"
                                class="mt-1 h-4 w-4 text-purple-600"
                                {{ old('entry_type') == 'specific_days' ? 'checked' : '' }}
                                onchange="selectPlanType('specific_days')">
                            <div class="ml-3">
                                <label for="type_specific_days" class="font-semibold text-gray-800 text-lg cursor-pointer">
                                    Specific Days
                                </label>
                                <p class="text-sm text-gray-600 mt-1">
                                    Different meal plans for each day of the week
                                </p>
                                {{-- <ul class="mt-3 text-sm text-gray-600 space-y-1">
                                    <li>✓ Detailed and customized</li>
                                    <li>✓ Different foods for each day</li>
                                    <li>✓ More precise control</li>
                                    <li>✓ Ideal for varied weekly routines</li>
                                </ul> --}}
                                {{-- <div class="mt-3 p-2 bg-purple-100 rounded text-xs text-purple-700">
                                    You can add different foods for Saturday, Sunday, Monday, etc.
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                @error('entry_type')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Combined Summary -->
            <div id="combinedPreview" class="mb-6 p-4 rounded-lg bg-gray-50 border border-gray-200 hidden">
                <h4 class="font-semibold text-gray-700 mb-2">Selection Summary:</h4>
                <div id="combinedPreviewContent" class="text-sm text-gray-600"></div>
            </div>

            <div class="flex justify-end">
                <button type="submit" id="continueBtn"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                    Continue to Step 2 →
                </button>
            </div>
        </form>
    </div>

    <script>
        let selectedMethodology = '{{ old('type', '') }}';
        let selectedPlanType = '{{ old('entry_type', '') }}';

        function selectMethodology(methodology) {
            selectedMethodology = methodology;

            // Update radio buttons
            document.getElementById('methodology_macro').checked = (methodology === 'macro_nutrients');
            document.getElementById('methodology_exchange').checked = (methodology === 'exchange_lists');

            // Update card styles - Methodology cards
            const methodologyCards = document.querySelectorAll('[onclick^="selectMethodology"]');
            methodologyCards.forEach(card => {
                card.classList.remove('border-blue-500', 'bg-blue-50', 'shadow-md', 'border-green-500', 'bg-green-50');
                card.classList.add('border-gray-300');
            });

            const selectedCard = methodology === 'macro_nutrients' ? methodologyCards[0] : methodologyCards[1];
            if (selectedCard) {
                selectedCard.classList.remove('border-gray-300');
                if (methodology === 'macro_nutrients') {
                    selectedCard.classList.add('border-blue-500', 'bg-blue-50', 'shadow-md');
                } else {
                    selectedCard.classList.add('border-green-500', 'bg-green-50', 'shadow-md');
                }
            }

            updateCombinedPreview();
            // checkFormValidity();
        }

        function selectPlanType(entry_type) {
            selectedPlanType = entry_type;

            // Update radio buttons
            document.getElementById('type_all_days').checked = (entry_type === 'all_days');
            document.getElementById('type_specific_days').checked = (entry_type === 'specific_days');

            // Update card styles - Plan Type cards
            const planTypeCards = document.querySelectorAll('[onclick^="selectPlanType"]');
            planTypeCards.forEach(card => {
                card.classList.remove('border-blue-500', 'bg-blue-50', 'shadow-md', 'border-purple-500', 'bg-purple-50');
                card.classList.add('border-gray-300');
            });

            const selectedCard = entry_type === 'all_days' ? planTypeCards[0] : planTypeCards[1];
            if (selectedCard) {
                selectedCard.classList.remove('border-gray-300');
                if (entry_type === 'all_days') {
                    selectedCard.classList.add('border-blue-500', 'bg-blue-50', 'shadow-md');
                } else {
                    selectedCard.classList.add('border-purple-500', 'bg-purple-50', 'shadow-md');
                }
            }

            updateCombinedPreview();
            // checkFormValidity();
        }

        // function updateCombinedPreview() {
        //     const combinedDiv = document.getElementById('combinedPreview');
        //     const combinedContent = document.getElementById('combinedPreviewContent');

        //     if (selectedMethodology && selectedPlanType) {
        //         combinedDiv.classList.remove('hidden');

        //         const methodologyName = selectedMethodology === 'macro_nutrients' ? 'Macro Nutrients' : 'Exchange Lists';
        //         const planTypeName = selectedPlanType === 'all_days' ? 'All Week Days' : 'Specific Days';

        //         combinedContent.innerHTML = `
        //             <div class="space-y-2">
        //                 <div class="flex items-center">
        //                     <span class="font-semibold w-32">Methodology:</span>
        //                     <span class="text-blue-600 font-medium">${methodologyName}</span>
        //                 </div>
        //                 <div class="flex items-center">
        //                     <span class="font-semibold w-32">Schedule:</span>
        //                     <span class="text-purple-600 font-medium">${planTypeName}</span>
        //                 </div>
        //                 <div class="text-xs text-gray-500 mt-2 pt-2 border-t border-gray-200">
        //                     ${selectedMethodology === 'macro_nutrients' ?
        //                         'You will set macro ratios for each meal' :
        //                         'You will select foods from exchange lists'}
        //                     ${selectedPlanType === 'all_days' ?
        //                         ' - Same plan for all 7 days' :
        //                         ' - Different plan for each day'}
        //                 </div>
        //             </div>
        //         `;
        //     } else {
        //         combinedDiv.classList.add('hidden');
        //     }
        // }

        // function checkFormValidity() {
        //     const methodologySelected = document.querySelector('input[name="type"]:checked');
        //     const typeSelected = document.querySelector('input[name="entry_type"]:checked');
        //     const continueBtn = document.getElementById('continueBtn');

        //     if (methodologySelected && typeSelected) {
        //         continueBtn.disabled = false;
        //     } else {
        //         continueBtn.disabled = true;
        //     }
        // }

        // Handle form submission - prevent empty selections
        document.getElementById('dietPlanForm').addEventListener('submit', function(e) {
            const selectedMethodology = document.querySelector('input[name="type"]:checked');
            const selectedType = document.querySelector('input[name="entry_type"]:checked');

            if (!selectedMethodology || !selectedType) {
                e.preventDefault();
                alert('Please select both a diet plan methodology and schedule before continuing.');
                return false;
            }
        });

        // Auto-select if there are old values
        document.addEventListener('DOMContentLoaded', function() {
            const checkedMethodology = document.querySelector('input[name="type"]:checked');
            const checkedType = document.querySelector('input[name="entry_type"]:checked');

            if (checkedMethodology) {
                selectMethodology(checkedMethodology.value);
            }

            if (checkedType) {
                selectPlanType(checkedType.value);
            }

            // Force check validity after a short delay
            setTimeout(function() {
                // checkFormValidity();
            }, 100);
        });
    </script>

@endsection
