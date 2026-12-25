@if ($growthChart['available'] ?? false)
    <div class="mt-6 rounded-lg border p-4">
        <h2 class="text-lg font-bold mb-3">
            WHO Growth Assessment
        </h2>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <strong>Age:</strong>
                {{ number_format($growthChart['age_months'], 1) }}
                months
            </div>

            <div>
                <strong>BMI:</strong>
                {{ $growthChart['bmi'] ?? 'N/A' }}
            </div>

            <div>
                <strong>Height:</strong>
                {{ $growthChart['height_cm'] ?? 'N/A' }} cm
            </div>

            <div>
                <strong>Weight:</strong>
                {{ $growthChart['weight_kg'] ?? 'N/A' }} kg
            </div>
        </div>

        {{-- WHO Z-scores and percentiles will be displayed here --}}
    </div>
@else
    <div class="mt-4 rounded-lg border border-yellow-300 bg-yellow-50 p-3 text-yellow-800">
        {{ $growthChart['message'] ?? 'Growth chart data is unavailable.' }}
    </div>
@endif