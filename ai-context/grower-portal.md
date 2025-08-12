# Grower Portal - AI Context

## Overview
The grower portal provides farmers/growers with access to their harvest deliveries, test results, payment records, and field performance metrics.

## Portal Access Scope

### Accessible Entities
Growers should ONLY see:
- Their own fields and harvest data
- Deliveries they've made
- Test results for their batches
- Their payment history
- Performance metrics for their fields
- Weather data for their region
- Farming best practices and guidelines

### Restricted Access
Growers should NEVER see:
- Other growers' data
- Customer information
- Sales prices
- Factory operations
- System administration
- Other organizations' data

## Key Features

### 1. Dashboard
```php
// New implementation - no direct legacy equivalent
// Similar to: ../steviasphere-legacy/resources/js/pages/Dashboards/FarmDashboard.vue
```

**Widgets:**
- Season summary (total delivered, average quality)
- Recent deliveries list
- Pending test results
- Payment status
- Weather alerts
- Field performance chart
- Upcoming harvest schedule

### 2. Field Management
```php
// Reference: ../steviasphere-legacy/app/Models/Field.php
// Reference: ../steviasphere-legacy/app/Http/Controllers/FieldController.php
```

**Features:**
- View assigned fields
- Field details and boundaries (map view)
- Planting/harvest history
- Yield tracking
- Weather data for each field
- Cultivation recommendations

**Business Rules:**
- Can only view fields assigned to them
- Cannot modify field boundaries
- Can update cultivation status

### 3. Delivery Management
```php
// Reference: ../steviasphere-legacy/app/Models/HarvestBatch.php
// Implement as: app/Http/Controllers/Grower/DeliveryController.php
```

**Features:**
- View all deliveries with status
- Track delivery from field to factory
- View wet/dry weight conversions
- Download delivery receipts
- Scan QR codes for batch tracking
- Submit delivery notes

**Delivery Status Flow:**
```
Harvested → In Transit → Delivered → Processing → Tested → Payment Approved
```

### 4. Quality & Test Results
```php
// Reference: ../steviasphere-legacy/app/Models/TestResult.php
// Reference: ../steviasphere-legacy/app/Models/TestReport.php
```

**Features:**
- View test results for deliveries
- Quality grade achieved
- Comparison with quality thresholds
- Historical quality trends
- Download test certificates
- Request retesting (if applicable)

**Quality Metrics Displayed:**
- Moisture content
- Stevioside levels
- Rebaudioside A content
- Foreign matter percentage
- Microbiological results

### 5. Payment & Financial
```php
// New feature - extend from Order/Payment concepts
```

**Features:**
- Payment history
- Pending payments
- Payment calculations breakdown
- Quality bonuses/deductions
- Seasonal summaries
- Export for accounting
- Payment method preferences

**Payment Calculation:**
```
Base Price × Dry Weight 
+ Quality Premium (if applicable)
- Deductions (moisture, foreign matter)
= Total Payment
```

### 6. Weather & Environmental
```php
// Reference: ../steviasphere-legacy/app/Models/WeatherStation.php
// Reference: ../steviasphere-legacy/app/Models/WeatherData.php
```

**Features:**
- Real-time weather for their region
- Historical weather patterns
- Irrigation recommendations
- Harvest timing suggestions
- Extreme weather alerts
- Seasonal forecasts

### 7. Resources & Support
**Features:**
- Farming best practices
- Cultivation guides
- Video tutorials
- FAQ section
- Contact field officers
- Request field visits
- Community forum (optional)

## Authentication & Authorization

### Login Flow
```php
// Grower-specific authentication
Route::post('/api/v1/portal/grower/login', [GrowerAuthController::class, 'login']);
```

### Permissions
```php
// Grower role permissions
$grower->givePermissionTo([
    'view-own-fields',
    'view-own-deliveries',
    'view-own-test-results',
    'view-own-payments',
    'create-delivery-notes',
    'view-weather-data',
    'download-own-certificates'
]);
```

### Data Scoping
```php
class GrowerDeliveryController extends Controller
{
    public function index(Request $request)
    {
        $deliveries = HarvestBatch::whereHas('field', function($query) {
            $query->where('grower_id', auth()->user()->grower_id);
        })
        ->with(['field', 'testResults', 'payments'])
        ->orderBy('harvest_date', 'desc')
        ->paginate();
    }
}
```

## UI/UX Considerations

### Design Principles
- Simple, intuitive interface
- Mobile-first (many growers use phones)
- Offline capability for critical features
- Visual data representation (charts, maps)
- Multi-language support
- Low bandwidth optimization

### Mobile App Considerations
```javascript
// Progressive Web App features
- Offline delivery recording
- QR code scanning
- GPS field mapping
- Photo upload for field conditions
- Push notifications for payments
```

### Component Structure
```vue
grower/components/DeliveryCard.vue
grower/components/FieldMap.vue
grower/components/QualityChart.vue
grower/components/PaymentSummary.vue
grower/components/WeatherWidget.vue
```

## API Endpoints

### Grower-Specific Routes
```php
Route::prefix('api/v1/portal/grower')->middleware(['auth:grower'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [GrowerDashboardController::class, 'index']);
    
    // Fields
    Route::get('/fields', [GrowerFieldController::class, 'index']);
    Route::get('/fields/{field}', [GrowerFieldController::class, 'show']);
    Route::put('/fields/{field}/status', [GrowerFieldController::class, 'updateStatus']);
    
    // Deliveries
    Route::get('/deliveries', [GrowerDeliveryController::class, 'index']);
    Route::get('/deliveries/{delivery}', [GrowerDeliveryController::class, 'show']);
    Route::post('/deliveries/{delivery}/notes', [GrowerDeliveryController::class, 'addNotes']);
    
    // Test Results
    Route::get('/test-results', [GrowerTestController::class, 'index']);
    Route::get('/test-results/{result}', [GrowerTestController::class, 'show']);
    Route::get('/test-results/{result}/certificate', [GrowerTestController::class, 'certificate']);
    
    // Payments
    Route::get('/payments', [GrowerPaymentController::class, 'index']);
    Route::get('/payments/{payment}', [GrowerPaymentController::class, 'show']);
    Route::get('/payments/summary/{year}', [GrowerPaymentController::class, 'yearlySummary']);
    
    // Weather
    Route::get('/weather/current', [GrowerWeatherController::class, 'current']);
    Route::get('/weather/forecast', [GrowerWeatherController::class, 'forecast']);
    Route::get('/weather/alerts', [GrowerWeatherController::class, 'alerts']);
});
```

## Business Logic

### Payment Calculations
```php
class PaymentService
{
    public function calculatePayment(HarvestBatch $batch): array
    {
        $basePrice = $this->getBasePrice($batch->harvest_date);
        $dryWeight = $batch->dry_weight;
        
        // Quality adjustments
        $qualityGrade = $batch->testResult->grade;
        $qualityMultiplier = $this->getQualityMultiplier($qualityGrade);
        
        // Deductions
        $moistureDeduction = $this->calculateMoistureDeduction($batch);
        $foreignMatterDeduction = $this->calculateForeignMatterDeduction($batch);
        
        $subtotal = $basePrice * $dryWeight * $qualityMultiplier;
        $deductions = $moistureDeduction + $foreignMatterDeduction;
        $total = $subtotal - $deductions;
        
        return [
            'base_price' => $basePrice,
            'dry_weight' => $dryWeight,
            'quality_multiplier' => $qualityMultiplier,
            'subtotal' => $subtotal,
            'deductions' => $deductions,
            'total' => $total
        ];
    }
}
```

### Grower Performance Metrics
```php
class GrowerMetricsService
{
    public function calculateMetrics(Grower $grower, $season): array
    {
        return [
            'total_delivered' => $this->getTotalDelivered($grower, $season),
            'average_quality' => $this->getAverageQuality($grower, $season),
            'yield_per_hectare' => $this->getYieldPerHectare($grower, $season),
            'payment_total' => $this->getPaymentTotal($grower, $season),
            'delivery_count' => $this->getDeliveryCount($grower, $season),
            'rejection_rate' => $this->getRejectionRate($grower, $season)
        ];
    }
}
```

## Notifications

### Push Notifications
- Delivery received confirmation
- Test results available
- Payment processed
- Weather alerts
- Harvest reminders
- Quality achievement badges

### SMS Notifications (Optional)
- Payment confirmation
- Critical weather alerts
- Delivery status updates

## Offline Capabilities

### Offline Features
```javascript
// Using Service Workers
- View recent deliveries
- Access test results
- Check payment history
- View field information
- Basic weather data
```

### Sync When Online
```javascript
// Queue offline actions
- Delivery notes
- Field status updates
- Photo uploads
- Form submissions
```

## Performance Requirements

- Mobile page load: < 3 seconds on 3G
- Offline mode activation: < 1 second
- Dashboard refresh: < 2 seconds
- PDF generation: < 5 seconds
- Image upload: Compressed before upload

## Testing Scenarios

1. **Mobile Access**: Test on various devices and network speeds
2. **Offline Mode**: Verify offline features work correctly
3. **Data Accuracy**: Validate calculations and metrics
4. **Language Support**: Test multi-language functionality
5. **Payment Calculations**: Verify all scenarios
6. **Weather Integration**: Test real-time updates

## Integration with Legacy System

### Data Migration
```php
// Map legacy grower data
Grower::create([
    'user_id' => $user->id,
    'organisation_id' => $organisation->id,
    'grower_code' => $this->generateGrowerCode(),
    'fields' => $this->mapGrowerFields($legacyData),
    'active_since' => $legacyData->created_at
]);
```

### Reference Legacy Implementation
- Farm dashboard: `../steviasphere-legacy/resources/js/pages/Dashboards/FarmDashboard.vue`
- Harvest batches: `../steviasphere-legacy/app/Http/Controllers/HarvestBatchController.php`
- Test results: `../steviasphere-legacy/app/Http/Controllers/TestResultController.php`

## Future Enhancements

- Mobile native app
- IoT integration for field sensors
- Drone imagery integration
- Predictive yield modeling
- Peer comparison (anonymized)
- Farming equipment marketplace
- Credit/loan integration