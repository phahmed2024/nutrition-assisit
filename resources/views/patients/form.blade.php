<!-- resources/views/patient/form.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Assessment Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 800px;
            margin: 0 auto;
        }
        .form-header {
            text-align: center;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .required-field::after {
            content: " *";
            color: red;
            font-weight: bold;
        }
        .section-title {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 10px;
            margin: 25px 0 15px 0;
            font-weight: 600;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px 30px;
            font-weight: 700;
            width: 100%;
            color: white;
            border-radius: 50px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>🏥 Health Assessment Form</h2>
                <p class="text-muted">Please fill out all required fields accurately</p>
                <div class="alert alert-info">
                    <strong>Patient:</strong> {{ $patient->name }}
                </div>
            </div>

            <form method="POST" action="{{ route('patient.form.submit', $submission->unique_token) }}">
                @csrf

                <!-- Body Measurements -->
                <div class="section-title">📏 Body Measurements</div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required-field">Height (cm)</label>
                        <input type="number" 
                               name="height_cm" 
                               class="form-control" 
                               required 
                               min="50" 
                               max="300"
                               step="0.1"
                               placeholder="e.g., 175">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required-field">Weight (kg)</label>
                        <input type="number" 
                               name="weight_kg" 
                               class="form-control" 
                               required 
                               min="10" 
                               max="500"
                               step="0.01"
                               placeholder="e.g., 70.5">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Target Weight (kg)</label>
                        <input type="number" 
                               name="target_weight" 
                               class="form-control" 
                               min="10" 
                               max="500"
                               step="0.01"
                               placeholder="e.g., 65">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Usual Weight (kg)</label>
                        <input type="number" 
                               name="usual_weight" 
                               class="form-control" 
                               min="10" 
                               max="500"
                               step="0.01"
                               placeholder="e.g., 72">
                    </div>
                </div>

                <!-- Circumference Measurements -->
                <div class="section-title">📊 Circumference Measurements</div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Waist (cm)</label>
                        <input type="number" 
                               name="waist_circum" 
                               class="form-control" 
                               min="20" 
                               max="300"
                               placeholder="e.g., 85">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Hip (cm)</label>
                        <input type="number" 
                               name="hip_circum" 
                               class="form-control" 
                               min="20" 
                               max="300"
                               placeholder="e.g., 100">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Mid-Upper Arm (cm)</label>
                        <input type="number" 
                               name="mid_upper_circm" 
                               class="form-control" 
                               min="10" 
                               max="100"
                               placeholder="e.g., 30">
                    </div>
                </div>

                <!-- Lifestyle & Health Status -->
                <div class="section-title">🏃 Lifestyle & Health Status</div>

                <div class="mb-3">
                    <label class="form-label required-field">Activity Level</label>
                    <select name="activity_level_id" class="form-control" required>
                        <option value="">Select your activity level...</option>
                        @foreach($activityLevels as $level)
                            <option value="{{ $level->id }}">
                                {{ $level->name }} - {{ $level->description ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label required-field">Pregnancy Status</label>
                    <select name="pregnant_period_id" class="form-control" required>
                        <option value="">Select pregnancy status...</option>
                        @foreach($pregnantPeriods as $period)
                            <option value="{{ $period->id }}">
                                {{ $period->name }}
                                @if($period->description)
                                    - {{ $period->description }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label required-field">Lactation Status</label>
                    <select name="lactating_period_id" class="form-control" required>
                        <option value="">Select lactation status...</option>
                        @foreach($lactatingPeriods as $period)
                            <option value="{{ $period->id }}">
                                {{ $period->name }}
                                @if($period->description)
                                    - {{ $period->description }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-submit">
                    ✅ Submit Form
                </button>
            </form>
        </div>
    </div>
</body>
</html>