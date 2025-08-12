# Feature Inventory - Extracted from Legacy System

Generated on: $(date)

## Table of Contents
1. [Routes and Controllers](#routes-and-controllers)
2. [Models and Relationships](#models-and-relationships)
3. [Database Structure](#database-structure)
4. [Services and Business Logic](#services-and-business-logic)
5. [Vue Components](#vue-components)
6. [API Endpoints](#api-endpoints)
7. [Validation Rules](#validation-rules)
8. [Events and Listeners](#events-and-listeners)

---

## Routes and Controllers

### Web Routes
```php
Route::get('/', function () {
Route::get('/app-entry', [EntryPointController::class, 'handle'])
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboards/farming', [App\Http\Controllers\Dashboards\FarmingDashboardController::class, 'index'])->name('dashboards.farming');
    Route::get('dashboards/farm', [App\Http\Controllers\Dashboards\FarmDashboardController::class, 'index'])->name('dashboards.farm');
    Route::get('dashboards/laboratory-manager', [App\Http\Controllers\Dashboards\LaboratoryManagerController::class, 'index'])->name('dashboards.laboratory-manager');
    Route::get('dashboards/stock', [App\Http\Controllers\Dashboards\StockDashboardController::class, 'index'])->name('dashboards.stock');
    Route::get('documentation', function () {
    Route::get('test-formatting', function () {
    Route::resource('organisations', OrganisationController::class);
    Route::resource('factories', FactoryController::class);
    Route::get('users', [UserManagementController::class, 'index'])->name('organisations.users.index');
    Route::get('users/create', [UserManagementController::class, 'create'])->name('organisations.users.create');
    Route::post('users', [UserManagementController::class, 'store'])->name('organisations.users.store');
    Route::get('users/{user}', [UserManagementController::class, 'show'])->name('organisations.users.show');
    Route::get('users/{user}/edit', [UserManagementController::class, 'edit'])->name('organisations.users.edit');
    Route::put('users/{user}', [UserManagementController::class, 'update'])->name('organisations.users.update');
    Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->name('organisations.users.destroy');
    Route::put('users/{user}/approve', [UserManagementController::class, 'approve'])->name('organisations.users.approve');
    Route::put('users/{user}/reject', [UserManagementController::class, 'reject'])->name('organisations.users.reject');
    Route::get('farming', function () {
    Route::resource('farming/farms', FarmController::class, [
    Route::resource('farming/fields', FieldController::class, [
    Route::resource('farming/harvests', HarvestController::class, [
    Route::resource('farming/dried-bags', DriedBagController::class, [
    Route::get('factory', function () {
    Route::resource('factory/stock-levels', StockLevelController::class, [
    Route::resource('factory/bales', BaleController::class, [
    Route::post('factory/bales/generate-barcode', [BaleController::class, 'generateBarcode'])
    Route::resource('factory/containers', ContainerController::class, [
    Route::get('factory/containers/{container}/bales/add', [\App\Http\Controllers\Factory\ContainerBaleController::class, 'create'])
    Route::post('factory/containers/{container}/bales', [\App\Http\Controllers\Factory\ContainerBaleController::class, 'store'])
    Route::delete('factory/containers/{container}/bales/{bale}', [\App\Http\Controllers\Factory\ContainerBaleController::class, 'destroy'])
    Route::get('factory/samples/{sample}/create-test-result', [ContainerSampleController::class, 'createTestResult'])
    Route::post('factory/samples/generate-sample-code', [ContainerSampleController::class, 'generateSampleCode'])
    Route::resource('factory/samples', ContainerSampleController::class, [
    Route::get('laboratory', function () {
    Route::resource('laboratory/samples', SampleController::class, [
    Route::post('laboratory/samples/generate-code', [SampleController::class, 'generateCode'])
    Route::resource('laboratory/test-results', TestResultController::class, [
    Route::get('laboratory/test-reports/create', [TestReportController::class, 'create'])->name('laboratory.test-reports.create');
    Route::post('laboratory/test-reports', [TestReportController::class, 'store'])->name('laboratory.test-reports.store');
    Route::get('laboratory/test-reports/{testReport}', [TestReportController::class, 'show'])->name('laboratory.test-reports.show');
    Route::delete('laboratory/test-reports/{testReport}', [TestReportController::class, 'destroy'])->name('laboratory.test-reports.destroy');
    Route::resource('laboratory/laboratories', LaboratoryController::class, [
    Route::get('laboratory/reports', [LaboratoryReportController::class, 'index'])->name('laboratory.reports.index');
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/orders', [CustomerController::class, 'orders'])->name('customers.orders.index');
    Route::get('customers/pricing', [CustomerController::class, 'pricing'])->name('customers.pricing.index');
    Route::resource('admin/customers', AdminCustomerController::class, [
    Route::get('admin/customers/{customer}/assign-container', [AdminCustomerController::class, 'assignContainerForm'])
    Route::post('admin/customers/{customer}/assign-container', [AdminCustomerController::class, 'assignContainer'])
    Route::delete('admin/customers/{customer}/containers/{container}', [AdminCustomerController::class, 'removeContainer'])
    Route::resource('admin/customers/{customer}/contacts', CustomerContactController::class, [
    Route::resource('admin/customers/{customer}/documents', \App\Http\Controllers\Admin\CustomerDocumentController::class, [
    Route::get('admin/customers/{customer}/documents/{document}/download', [\App\Http\Controllers\Admin\CustomerDocumentController::class, 'download'])
    Route::get('customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('customer/orders', [CustomerController::class, 'customerOrders'])->name('customer.orders');
    Route::get('customer/products', [CustomerController::class, 'products'])->name('customer.products');
    Route::get('customer/shipments', [CustomerController::class, 'shipments'])->name('customer.shipments');
    Route::get('customer/invoices', [CustomerController::class, 'invoices'])->name('customer.invoices');
    Route::get('customer/account', [CustomerController::class, 'account'])->name('customer.account');
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class);
    Route::get('sales', [SalesController::class, 'index'])->name('sales.index');
    Route::get('sales/orders', [SalesController::class, 'orders'])->name('sales.orders.index');
    Route::get('sales/shipments', [SalesController::class, 'shipments'])->name('sales.shipments.index');
    Route::get('sales/invoices', [SalesController::class, 'invoices'])->name('sales.invoices.index');
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('analytics/production', [AnalyticsController::class, 'production'])->name('analytics.production');
    Route::get('analytics/sales', [AnalyticsController::class, 'sales'])->name('analytics.sales');
    Route::get('analytics/quality', [AnalyticsController::class, 'quality'])->name('analytics.quality');
    Route::get('analytics/financial', [AnalyticsController::class, 'financial'])->name('analytics.financial');
    Route::get('executive/dashboard', [ExecutiveController::class, 'dashboard'])->name('executive.dashboard');
    Route::get('executive/reports', [ExecutiveController::class, 'reports'])->name('executive.reports');
        Route::resource('stations', WeatherStationController::class)->parameters([
        Route::post('stations/{weatherStation}/sync', [WeatherStationController::class, 'sync'])->name('stations.sync');
        Route::post('stations/{weatherStation}/backfill', [WeatherStationController::class, 'backfill'])->name('stations.backfill');
        Route::get('stations/{weatherStation}/data', [WeatherDataController::class, 'index'])->name('data.index');
        Route::get('data/farm/{farm}', [WeatherDataController::class, 'farmWeather'])->name('data.farm');
        Route::get('data/station/{station}', [WeatherDataController::class, 'stationWeather'])->name('data.station');
        Route::get('data/date-range/{station}', [WeatherDataController::class, 'dateRange'])->name('data.date-range');
        Route::get('reports', [WeatherReportsController::class, 'index'])->name('reports.index');
        Route::post('reports/generate', [WeatherDataController::class, 'generateReport'])->name('reports.generate');
        Route::get('reports/rainfall', [WeatherDataController::class, 'rainfallReport'])->name('reports.rainfall');
        Route::get('reports/rainfall/export', [WeatherDataController::class, 'exportRainfallReportPdf'])->name('reports.rainfall.export');
        Route::get('reports/temperature', [WeatherDataController::class, 'temperatureReport'])->name('reports.temperature');
        Route::get('reports/temperature/export', [WeatherDataController::class, 'exportTemperatureReportPdf'])->name('reports.temperature.export');
        Route::get('reports/humidity', [WeatherDataController::class, 'humidityReport'])->name('reports.humidity');
        Route::get('reports/humidity/export', [WeatherDataController::class, 'exportHumidityReportPdf'])->name('reports.humidity.export');
        Route::get('reports/wind', [WeatherDataController::class, 'windReport'])->name('reports.wind');
        Route::get('reports/wind/export', [WeatherDataController::class, 'exportWindReportPdf'])->name('reports.wind.export');
        Route::get('reports/{report}/retry', [WeatherDataController::class, 'retryReport'])->name('reports.retry');
        Route::get('reports/{report}/download', [WeatherDataController::class, 'downloadReport'])->name('reports.download');
        Route::delete('reports/{report}', [WeatherDataController::class, 'deleteReport'])->name('reports.delete');
        Route::get('/reports/weather/rainfall', [WeatherDataController::class, 'showRainfallReport'])->name('weather.rainfall-report');
        Route::get('/reports/weather/temperature', [WeatherDataController::class, 'showTemperatureReport'])->name('weather.temperature-report');
        Route::get('/reports/weather/humidity', [WeatherDataController::class, 'showHumidityReport'])->name('weather.humidity-report');
        Route::get('/reports/weather/wind', [WeatherDataController::class, 'showWindReport'])->name('weather.wind-report');
        Route::get('/reports/weather/irrigation', [WeatherDataController::class, 'showIrrigationReport'])->name('weather.irrigation-report');
        Route::get('/reports/weather/rainfall/export-pdf', [WeatherDataController::class, 'exportRainfallReportPdf'])->name('weather.export-rainfall-report-pdf');
        Route::get('/reports/weather/temperature/export-pdf', [WeatherDataController::class, 'exportTemperatureReportPdf'])->name('weather.export-temperature-report-pdf');
        Route::get('/reports/weather/humidity/export-pdf', [WeatherDataController::class, 'exportHumidityReportPdf'])->name('weather.export-humidity-report-pdf');
        Route::get('/reports/weather/wind/export-pdf', [WeatherDataController::class, 'exportWindReportPdf'])->name('weather.export-wind-report-pdf');
        Route::get('/reports/weather/irrigation/export-pdf', [WeatherDataController::class, 'exportIrrigationReportPdf'])->name('weather.export-irrigation-report-pdf');
    Route::post('harvest-batches/import', [HarvestBatchController::class, 'importCsv'])->name('harvest-batches.import');
    Route::resource('harvest-batches', HarvestBatchController::class);
    Route::resource('drying-batches', DryingBatchController::class);
    Route::get('drying-batches/{dryingBatch}/add-bags', [DryingBatchController::class, 'addBags'])->name('drying-batches.add-bags');
    Route::post('drying-batches/{dryingBatch}/bags', [DryingBatchController::class, 'storeBag'])->name('drying-batches.store-bag');
    Route::post('drying-batches/{dryingBatch}/start-drying', [DryingBatchController::class, 'startDrying'])->name('drying-batches.start-drying');
    Route::post('drying-batches/{dryingBatch}/finish-drying', [DryingBatchController::class, 'finishDrying'])->name('drying-batches.finish-drying');
    Route::post('drying-batches/{dryingBatch}/complete-bagging', [DryingBatchController::class, 'completeBagging'])->name('drying-batches.complete-bagging');
    Route::resource('dryers', DryerController::class);
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::get('settings/roles', [RoleController::class, 'index'])->name('settings.roles.index');
        Route::post('settings/roles', [RoleController::class, 'store'])->name('settings.roles.store');
        Route::put('settings/roles/{role}', [RoleController::class, 'update'])->name('settings.roles.update');
        Route::delete('settings/roles/{role}', [RoleController::class, 'destroy'])->name('settings.roles.destroy');
    Route::get('settings/system', [SettingsController::class, 'system'])->name('settings.system');
    Route::resource('pre-shipment-samples', PreShipmentSampleController::class);
    Route::get('pre-shipment-samples/{preShipmentSample}/select-bales', [PreShipmentSampleController::class, 'selectBales'])
    Route::post('pre-shipment-samples/{preShipmentSample}/bales', [PreShipmentSampleController::class, 'storeBales'])
    Route::post('pre-shipment-samples/{preShipmentSample}/test-results', [PreShipmentSampleController::class, 'storeTestResult'])
    Route::get('/qrcode', [QrCodeController::class, 'generate'])->name('qrcode.generate');
        Route::get('/shipments', [TransportShipmentController::class, 'index'])->name('shipments.index');
        Route::get('/shipments/create', [TransportShipmentController::class, 'create'])->name('shipments.create');
        Route::post('/shipments', [TransportShipmentController::class, 'store'])->name('shipments.store');
        Route::get('/shipments/{shipment}', [TransportShipmentController::class, 'show'])->name('shipments.show');
        Route::get('/shipments/{shipment}/edit', [TransportShipmentController::class, 'edit'])->name('shipments.edit');
        Route::put('/shipments/{shipment}', [TransportShipmentController::class, 'update'])->name('shipments.update');
        Route::delete('/shipments/{shipment}', [TransportShipmentController::class, 'destroy'])->name('shipments.destroy');
        Route::get('/shipments/{shipment}/manage-bags', [TransportShipmentController::class, 'manageBags'])->name('shipments.manage-bags');
        Route::post('/shipments/{shipment}/mark-received', [TransportShipmentController::class, 'markBagsAsReceived'])->name('shipments.mark-received');
        Route::post('/shipments/{shipment}/bags', [TransportBagController::class, 'store'])->name('bags.store');
        Route::post('/shipments/{shipment}/bags/batch', [TransportBagController::class, 'storeBatch'])->name('bags.store-batch');
        Route::put('/bags/{bag}', [TransportBagController::class, 'update'])->name('bags.update');
        Route::delete('/bags/{bag}', [TransportBagController::class, 'destroy'])->name('bags.destroy');
        Route::get('/deleafing', [DeleafingBatchController::class, 'index'])->name('deleafing.index');
        Route::get('/deleafing/create', [DeleafingBatchController::class, 'create'])->name('deleafing.create');
        Route::post('/deleafing', [DeleafingBatchController::class, 'store'])->name('deleafing.store');
        Route::get('/deleafing/{batch}', [DeleafingBatchController::class, 'show'])->name('deleafing.show');
        Route::get('/deleafing/{batch}/edit', [DeleafingBatchController::class, 'edit'])->name('deleafing.edit');
        Route::put('/deleafing/{batch}', [DeleafingBatchController::class, 'update'])->name('deleafing.update');
        Route::delete('/deleafing/{batch}', [DeleafingBatchController::class, 'destroy'])->name('deleafing.destroy');
        Route::get('/deleafing/{batch}/manage-bags', [DeleafingBatchController::class, 'manageBags'])->name('deleafing.manage-bags');
        Route::post('/deleafing/{batch}/bags', [DeleafingBatchController::class, 'addBag'])->name('deleafing.add-bag');
        Route::delete('/deleafing/{batch}/bags', [DeleafingBatchController::class, 'removeBag'])->name('deleafing.remove-bag');
        Route::post('/deleafing/{batch}/complete', [DeleafingBatchController::class, 'completeDeleafing'])->name('deleafing.complete');
        Route::post('/deleafing/{batch}/start', [DeleafingBatchController::class, 'startDeleafing'])->name('deleafing.start');
        Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');
        Route::get('/drivers/create', [DriverController::class, 'create'])->name('drivers.create');
        Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');
        Route::get('/drivers/{driver}', [DriverController::class, 'show'])->name('drivers.show');
        Route::get('/drivers/{driver}/edit', [DriverController::class, 'edit'])->name('drivers.edit');
        Route::put('/drivers/{driver}', [DriverController::class, 'update'])->name('drivers.update');
        Route::delete('/drivers/{driver}', [DriverController::class, 'destroy'])->name('drivers.destroy');
        Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
        Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
        Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
        Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');
        Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
        Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
        Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
        Route::post('shipments/{shipment}/add-dried-bag', [TransportBagController::class, 'addDriedBag'])
        Route::post('shipments/{shipment}/add-multiple-dried-bags', [TransportBagController::class, 'addMultipleDriedBags'])
```

## Models and Relationships

### Bale
```php
// Fillable fields
    protected $fillable = [
        'factory_id',
        'deleafing_batch_id',
        'bale_number',
        'barcode',
        'weight',
        'production_date',
        'status',
        'notes',
    ];


// Relationships
```

### Container
```php
// Fillable fields
    protected $fillable = [
        'factory_id',
        'container_number',
        'status',
        'target_market',
        'shipping_date',
        'notes',
    ];

    /**
     * The attributes that should be cast.

// Relationships
```

### ContainerSample
```php
// Fillable fields
    protected $fillable = [
        'container_id',
        'sample_code',
        'sampling_date',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>

// Relationships
```

### Customer
```php
// Fillable fields
    protected $fillable = [
        'name',
        'code',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'phone',
        'email',
        'website',

// Relationships
```

### CustomerContact
```php
// Fillable fields
    protected $fillable = [
        'customer_id',
        'name',
        'position',
        'email',
        'phone',
        'mobile',
        'is_primary',
        'notes',
    ];


// Relationships
```

### CustomerDocument
```php
// Fillable fields
    protected $fillable = [
        'customer_id',
        'name',
        'file_path',
        'document_type',
        'description',
        'effective_date',
        'expiry_date',
        'is_active',
    ];


// Relationships
```

### DeleafingBatch
```php
// Fillable fields
    protected $fillable = [
        'batch_number',
        'factory_id',
        'processed_date',
        'total_weight',
        'leaf_weight',
        'leaf_bag_count',
        'status',
        'stage',
        'notes',
        'started_at',

// Relationships
```

### DriedBag
```php
// Fillable fields
    protected $fillable = [
        'harvest_id',
        'field_id',
        'drying_batch_id',
        'bag_number',
        'weight',
        'status',
        'is_active',
        'notes',
        'is_mixed_origin',
    ];

// Relationships
```

### Driver
```php
// Fillable fields
    protected $fillable = [
        'name',
        'phone_number',
        'license_number',
        'license_type',
        'license_expiry_date',
        'organisation_id',
        'is_active',
        'notes',
    ];


// Relationships
```

### Dryer
```php
// Fillable fields
    protected $fillable = [
        'name',
        'capacity',
        'location',
        'is_active',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *

// Relationships
```

### DryingBatch
```php
// Fillable fields
    protected $fillable = [
        'process_date',
        'dryer_id',
        'user_id',
        'stage',
        'notes',
        'started_at',
        'completed_at',
        'bags_completed_at',
    ];


// Relationships
```

### ExportInquiry
```php
// Fillable fields
    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'country',
        'position',
        'inquiry_details',
        'estimated_volume',
        'volume_unit',
        'timeframe',

// Relationships
```

### Factory
```php
// Fillable fields
    protected $fillable = [
        'organisation_id',
        'name',
        'location',
        'latitude',
        'longitude',
    ];

    /**
     * The attributes that should be cast.
     *

// Relationships
```

### Farm
```php
// Fillable fields
    protected $fillable = [
        'organisation_id',
        'name',
        'location',
        'latitude',
        'longitude',
        'boundaries',
        'description',
        'farm_code',
    ];


// Relationships
```

### FarmingBlock
```php
// Fillable fields
    protected $fillable = [
        'organisation_id',
        'name',
        'block_code',
        'soil_type',
        'clay_content',
        'latitude',
        'longitude',
    ];

    /**

// Relationships
```

### Field
```php
// Fillable fields
    protected $fillable = [
        'farm_id',
        'name',
        'field_code',
        'soil_type',
        'clay_content',
        'latitude',
        'longitude',
        'area',
        'boundaries',
    ];

// Relationships
```

### Harvest
```php
// Fillable fields
    protected $fillable = [
        'field_id',
        'harvest_date',
        'wet_weight',
        'dry_weight',
        'dried_leaf_weight',
        'is_deleafed',
        'is_discarded',
    ];

    /**

// Relationships
```

### HarvestBatch
```php
// Fillable fields
    protected $fillable = [
        'field_id',
        'harvest_date',
        'row_from',
        'row_to',
        'wet_weight',
        'notes',
        'status',
    ];

    /**

// Relationships
```

### Laboratory
```php
// Fillable fields
    protected $fillable = [
        'name',
        'is_internal',
        'address',
        'contact_info',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *

// Relationships
```

### LeafBag
```php
// Fillable fields
    protected $fillable = [
        'deleafing_batch_id',
        'factory_id',
        'bag_number',
        'weight',
        'status',
        'is_active',
        'notes',
    ];

    /**

// Relationships
```

### Order
```php
// Fillable fields
    protected $fillable = [
        'customer_id',
        'order_number',
        'order_date',
        'status',
        'payment_terms',
        'shipping_method',
        'expected_delivery_date',
        'notes',
        'total_amount',
        'currency',

// Relationships
```

### OrderItem
```php
// Fillable fields
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'container_id',
        'notes',
    ];

    /**

// Relationships
```

### Organisation
```php
// Fillable fields
    protected $fillable = [
        'name',
        'code',
        'address',
        'country',
    ];

    /**
     * Get the farms for the organisation.
     */
    public function farms(): HasMany

// Relationships
```

### PreShipmentBaleSample
```php
// Fillable fields
    protected $fillable = [
        'pre_shipment_sample_id',
        'bale_id',
        'sample_weight',
        'is_included_in_composite',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *

// Relationships
```

### PreShipmentSample
```php
// Fillable fields
    protected $fillable = [
        'customer_id',
        'order_id',
        'sample_code',
        'sampling_date',
        'sampling_mode',
        'total_bales',
        'sampled_bales',
        'composite_sample_weight',
        'status',
        'is_pass',

// Relationships
```

### Product
```php
// Fillable fields
    protected $fillable = [
        'name',
        'sku',
        'description',
        'category',
        'grade',
        'unit_of_measure',
        'default_price',
        'currency',
        'is_active',
        'specifications',

// Relationships
```

### QualityThreshold
```php
// Fillable fields
    protected $fillable = [
        'customer_id',
        'name',
        'test_type',
        'min_value',
        'max_value',
        'additional_parameters',
        'is_active',
        'description',
    ];


// Relationships
```

### Sample
```php
// Fillable fields
    protected $fillable = [
        'harvest_id',
        'sample_code',
        'sample_type',
        'processing_stage',
        'location_details',
        'sampling_date',
        'description',
    ];

    /**

// Relationships
```

### StockLevel
```php
// Fillable fields
    protected $fillable = [
        'factory_id',
        'harvest_id',
        'date_recorded',
        'dried_stem_stock',
        'dried_leaf_stock',
        'dried_combined_stock',
    ];

    /**
     * The attributes that should be cast.

// Relationships
```

### StockMovement
```php
// Fillable fields
    protected $fillable = [
        'factory_id',
        'harvest_id',
        'movement_date',
        'movement_type',
        'stock_type',
        'quantity',
        'source_type',
        'source_id',
        'notes',
    ];

// Relationships
```

### TestReport
```php
// Fillable fields
    protected $fillable = [
        'test_result_id',
        'file_name',
        'file_path',
        'file_size',
        'mime_type',
        'laboratory_name',
        'report_date',
    ];

    /**

// Relationships
```

### TestResult
```php
// Fillable fields
    protected $fillable = [
        'sample_id',
        'test_type_id',
        'laboratory_id',
        'test_date',
        'numeric_result',
        'text_result',
        'steviol_glycosides',
        'is_pass',
        'target_market',
        'notes',

// Relationships
```

### TestType
```php
// Fillable fields
    protected $fillable = [
        'name',
        'unit',
        'description',
    ];

    /**
     * Get the test results for this test type.
     */
    public function testResults(): HasMany
    {

// Relationships
```

### TransportBag
```php
// Fillable fields
    protected $fillable = [
        'transport_shipment_id',
        'harvest_id',
        'field_id',
        'dried_bag_id',
        'drying_batch_id',
        'bag_identifier',
        'weight',
        'status',
        'notes',
    ];

// Relationships
```

### TransportShipment
```php
// Fillable fields
    protected $fillable = [
        'shipment_number',
        'driver_id',
        'vehicle_id',
        'departure_date',
        'departure_location_id',
        'arrival_date',
        'arrival_location_id',
        'status',
        'total_bag_count',
        'expected_total_weight',

// Relationships
```

### User
```php
// Fillable fields
    protected $fillable = [
        'name',
        'email',
        'password',
        'workos_id',
        'avatar',
        'approval_status',
        'role_type',
    ];

    /**

// Relationships
```

### Vehicle
```php
// Fillable fields
    protected $fillable = [
        'registration_number',
        'type',
        'make',
        'model',
        'year',
        'capacity_kg',
        'insurance_expiry',
        'last_maintenance',
        'next_maintenance',
        'organisation_id',

// Relationships
```

### WeatherData
```php
// Fillable fields
    protected $fillable = [
        'weather_station_id',
        'recorded_at',
        'recorded_date',
        'temperature',
        'temp_min',
        'temp_max',
        'delta_t',
        'humidity',
        'rh_min',
        'rh_max',

// Relationships
```

### WeatherReport
```php
// Fillable fields
    protected $fillable = [
        'title',
        'type',
        'weather_station_id',
        'start_date',
        'end_date',
        'status',
        'data',
        'file_path',
    ];


// Relationships
```

### WeatherStation
```php
// Fillable fields
    protected $fillable = [
        'farm_id',
        'station_identifier',
        'name',
        'description',
        'latitude',
        'longitude',
        'is_active',
        'last_sync_at',
        'last_successful_sync_at',
        'data_from',

// Relationships
```

## Database Structure

### Migrations (in order)
```
0001_01_01_000000_create_users_table.php
0001_01_01_000001_create_cache_table.php
0001_01_01_000002_create_jobs_table.php
2025_02_26_111753_create_organisations_table.php
2025_02_26_111754_create_farming_blocks_table.php
2025_02_26_111755_create_harvests_table.php
2025_02_26_111755_create_samples_table.php
2025_02_26_111755_create_stock_levels_table.php
2025_02_26_111756_create_factories_table.php
2025_03_06_202738_add_stevia_weights_to_harvests_table.php
2025_03_06_202816_add_stock_types_to_stock_levels_table.php
2025_03_06_205722_create_farms_table.php
2025_03_06_205734_rename_farming_blocks_to_fields.php
2025_03_06_211121_add_foreign_key_to_harvests_table.php
2025_03_06_212708_modify_samples_table.php
2025_03_06_212718_create_test_types_table.php
2025_03_06_212742_create_test_results_table.php
2025_03_06_212756_create_test_reports_table.php
2025_03_07_110758_add_is_discarded_to_harvests_table.php
2025_03_07_121102_create_laboratories_table.php
2025_03_07_121440_add_laboratory_id_to_test_results_table.php
2025_03_07_130620_add_steviol_glycosides_to_test_results_table.php
2025_03_07_212815_create_permission_tables.php
2025_03_08_003303_add_code_to_organisations_table.php
2025_03_08_003310_add_bag_number_to_harvests_table.php
2025_03_08_110135_remove_bag_number_from_harvests_table.php
2025_03_08_110145_add_sample_type_and_processing_stage_to_samples_table.php
2025_03_08_110153_create_bales_table.php
2025_03_08_221140_add_password_to_users_table.php
2025_03_09_130950_create_containers_table.php
2025_03_09_131037_create_container_bale_table.php
2025_03_09_131110_create_container_samples_table.php
2025_03_09_142433_fix_migration_order.php
2025_03_09_150220_fix_migration_order.php
2025_03_09_150736_create_container_bale_table_without_constraints.php
2025_03_09_181734_create_stock_movements_table.php
2025_03_09_183233_add_factory_id_to_farms_table.php
2025_03_11_104908_create_customers_table.php
2025_03_11_104934_create_customer_contacts_table.php
2025_03_11_104950_create_container_customer_table.php
2025_03_11_233210_fix_fields_foreign_key_constraint.php
2025_03_12_084957_create_products_table.php
2025_03_12_091522_create_orders_table.php
2025_03_12_091537_create_order_items_table.php
2025_03_12_101607_create_weather_stations_table.php
2025_03_12_101617_create_weather_data_table.php
2025_03_12_104953_add_additional_fields_to_weather_data_table.php
2025_03_12_191352_create_customer_documents_table.php
2025_03_12_add_location_to_factories_table.php
2025_03_13_233203_create_pre_shipment_samples_table.php
2025_03_13_233210_create_pre_shipment_bale_samples_table.php
2025_03_13_233217_create_quality_thresholds_table.php
2025_03_14_141802_create_export_inquiries_table.php
2025_03_17_192049_add_approval_status_to_users_table.php
2025_03_17_213903_add_role_type_to_users_table.php
2025_03_18_191017_create_transport_shipments_table.php
2025_03_18_191023_create_transport_bags_table.php
2025_03_18_191031_create_deleafing_batches_table.php
2025_03_18_191038_create_deleafing_batch_bags_table.php
2025_03_18_191044_add_deleafing_batch_id_to_bales_table.php
2025_03_18_205257_create_drivers_table.php
2025_03_18_205302_create_vehicles_table.php
2025_03_18_205307_update_transport_shipments_table_add_relationships.php
2025_03_18_214939_create_dried_bags_table.php
2025_03_18_215430_add_dried_bag_id_to_transport_bags_table.php
2025_03_19_203849_add_boundaries_to_fields_table.php
2025_03_19_215949_add_boundaries_to_farms_table.php
2025_03_21_000001_create_harvest_batches_table.php
2025_03_21_000002_create_drying_batches_table.php
2025_03_21_000003_create_harvest_batch_drying_batch_table.php
2025_03_21_000004_update_dried_bags_add_drying_batch_id.php
2025_03_22_000001_fix_drying_batch_pivot_table.php
2025_03_22_195742_add_drying_batch_id_to_transport_bags_table.php
2025_03_22_200711_make_harvest_id_nullable_in_transport_bags_table.php
2025_03_23_120058_add_timestamps_to_container_bale_table.php
2025_03_23_122531_remove_harvest_id_from_bales_table.php
2025_03_23_182202_remove_status_from_drying_batches_table.php
2025_03_24_210710_add_dried_combined_stock_to_stock_levels_table.php
2025_03_24_221045_add_dried_combined_stock_type_to_stock_movements.php
2025_03_25_000001_create_dryers_table.php
2025_03_25_000002_update_drying_batches_add_dryer_id.php
2025_04_19_182154_create_weather_reports_table.php
2025_04_20_144605_add_coordinates_to_weather_stations_table.php
2025_05_01_000001_add_status_to_harvest_batches.php
2025_05_01_160730_add_is_mixed_origin_to_dried_bags_table.php
2025_05_03_000001_add_stage_timestamps_to_drying_batches.php
2025_05_04_000001_set_default_stage_values.php
2025_05_04_100000_make_harvest_id_nullable_in_dried_bags.php
2025_05_04_200000_add_stage_tracking_to_deleafing_batches.php
2025_05_04_300000_create_leaf_bags_table.php
```

## Services and Business Logic

### Available Services
```
DeleafingStockService.php
DryingStockService.php
PreShipmentSampleService.php
QrCodeService.php
StockLevelService.php
StockService.php
VersionService.php
WeatherStationService.php
```

### DeleafingStockService Methods
```php
    public function processDeleafingBatchCompletion(DeleafingBatch $deleafingBatch): bool
    public function processLeafBagCreation(LeafBag $leafBag): bool
```

### DryingStockService Methods
```php
    public function processDryingBatchCompletion(DryingBatch $dryingBatch): bool
    public function processTransportShipment(TransportShipment $shipment): bool
```

### PreShipmentSampleService Methods
```php
    public function createSample(array $data): PreShipmentSample
    public function selectBalesToSample(PreShipmentSample $sample, Collection $bales): array
    public function addBaleSamples(PreShipmentSample $sample, array $baleIds): Collection
    public function addTestResult(PreShipmentSample $sample, array $testData): TestResult
    public function checkSampleCompletion(PreShipmentSample $sample): bool
    public function getBaleDistribution(int $totalBales, int $samplesToTake): array
```

### QrCodeService Methods
```php
    public function generateQrCode(string $text, int $size = 200): string
```

### StockLevelService Methods
```php
    public function updateAllStockLevels(): void
    public function updateStockLevelsForFactory(Factory $factory): void
    public function getStockLevelHistory(int $factoryId, string $stockType, Carbon $startDate, Carbon $endDate): array
```

### StockService Methods
```php
    public function addDriedStemStock(Harvest $harvest): bool
    public function processDeleafedHarvest(Harvest $harvest): bool
```

### VersionService Methods
```php
    public function getCurrentVersion(): string
```

## Vue Components

### Page Components
```
About.vue
Admin/Customers/AssignContainer.vue
Admin/Customers/Contacts/Create.vue
Admin/Customers/Contacts/Edit.vue
Admin/Customers/Create.vue
Admin/Customers/Documents/Create.vue
Admin/Customers/Documents/Edit.vue
Admin/Customers/Documents/Index.vue
Admin/Customers/Documents/Show.vue
Admin/Customers/Edit.vue
Admin/Customers/Index.vue
Admin/Customers/Show.vue
Analytics/Financial.vue
Analytics/Index.vue
Analytics/Production.vue
Analytics/Quality.vue
Analytics/Sales.vue
Auth/Login.vue
Auth/PendingApproval.vue
Auth/Register.vue
Auth/SetPassword.vue
Contact.vue
Customer/Dashboard.vue
Customers/Index.vue
Customers/Orders.vue
Customers/Pricing.vue
Dashboard.vue
Dashboards/FarmDashboard.vue
Dashboards/FarmingDashboard.vue
Dashboards/LaboratoryManager.vue
Dashboards/StockDashboard.vue
Documentation.vue
Dryers/Create.vue
Dryers/Edit.vue
Dryers/Index.vue
Dryers/Show.vue
DryingBatches/AddBags.vue
DryingBatches/Create.vue
DryingBatches/Edit.vue
DryingBatches/Index.vue
DryingBatches/Show.vue
Executive/Dashboard.vue
Executive/Reports.vue
ExportInquiry.vue
ExportInquiryThankYou.vue
Factories/Create.vue
Factories/Edit.vue
Factories/Index.vue
Factories/Show.vue
Factory/Bales/Create.vue
Factory/Bales/Edit.vue
Factory/Bales/Index.vue
Factory/Bales/Show.vue
Factory/Containers/AddBales.vue
Factory/Containers/Create.vue
Factory/Containers/Edit.vue
Factory/Containers/Index.vue
Factory/Containers/Show.vue
Factory/Index.vue
Factory/Samples/Index.vue
Factory/StockLevels/Create.vue
Factory/StockLevels/Index.vue
Farming.vue
Farming/Blocks/Create.vue
Farming/Blocks/Edit.vue
Farming/Blocks/Index.vue
Farming/Blocks/Show.vue
Farming/DriedBags/Create.vue
Farming/DriedBags/Edit.vue
Farming/DriedBags/Index.vue
Farming/DriedBags/Show.vue
Farming/Farms/Create.vue
Farming/Farms/Edit.vue
Farming/Farms/Index.vue
Farming/Farms/Show.vue
Farming/Fields/Create.vue
Farming/Fields/Edit.vue
Farming/Fields/Index.vue
Farming/Fields/Show.vue
Farming/Harvests/Create.vue
Farming/Harvests/Edit.vue
Farming/Harvests/Index.vue
Farming/Harvests/Show.vue
Farming/Index.vue
Gallery.vue
HarvestBatches/Create.vue
HarvestBatches/Edit.vue
HarvestBatches/Index.vue
HarvestBatches/Show.vue
Laboratory/Index.vue
Laboratory/Laboratories/Create.vue
Laboratory/Laboratories/Edit.vue
Laboratory/Laboratories/Index.vue
Laboratory/Laboratories/Show.vue
Laboratory/Reports/Index.vue
Laboratory/Samples/Create.vue
Laboratory/Samples/Edit.vue
Laboratory/Samples/Index.vue
Laboratory/Samples/Show.vue
Laboratory/TestReports/Create.vue
Laboratory/TestResults/Create.vue
Laboratory/TestResults/Edit.vue
Laboratory/TestResults/Index.vue
Laboratory/TestResults/Show.vue
Orders/Create.vue
Orders/Edit.vue
Orders/Index.vue
Orders/Show.vue
Organisations/Create.vue
Organisations/Edit.vue
Organisations/Index.vue
Organisations/Show.vue
PreShipmentSamples/Create.vue
PreShipmentSamples/Index.vue
PreShipmentSamples/SelectBales.vue
PreShipmentSamples/Show.vue
Products/Create.vue
Products/Edit.vue
Products/Index.vue
Products/Show.vue
Reports/Irrigation.vue
Research.vue
Sales/Index.vue
Sales/Invoices.vue
Sales/Orders.vue
Sales/Shipments.vue
settings/Appearance.vue
settings/Index.vue
settings/Profile.vue
settings/Roles/Index.vue
settings/System/Index.vue
settings/Users/Index.vue
Sustainability.vue
TestFormatting.vue
Transport/DeleafingBatches/Create.vue
Transport/DeleafingBatches/Edit.vue
Transport/DeleafingBatches/Index.vue
Transport/DeleafingBatches/ManageBags.vue
Transport/DeleafingBatches/Show.vue
Transport/Drivers/Create.vue
Transport/Drivers/Edit.vue
Transport/Drivers/Index.vue
Transport/Drivers/Show.vue
Transport/Shipments/Create.vue
Transport/Shipments/Edit.vue
Transport/Shipments/Index.vue
Transport/Shipments/ManageBags.vue
Transport/Shipments/Show.vue
Transport/Vehicles/Create.vue
Transport/Vehicles/Edit.vue
Transport/Vehicles/Index.vue
Transport/Vehicles/Show.vue
Users/Create.vue
Users/Edit.vue
Users/Index.vue
Users/Show.vue
Weather/Data/Index.vue
Weather/Data/Station.vue
Weather/Reports/Humidity.vue
Weather/Reports/Index.vue
Weather/Reports/Rainfall.vue
Weather/Reports/Temperature.vue
Weather/Reports/Wind.vue
Weather/Stations/Create.vue
Weather/Stations/Edit.vue
Weather/Stations/Index.vue
Weather/Stations/Show.vue
Welcome copy.vue
Welcome.vue
```

### Shared Components
```
AppContent.vue
AppearanceTabs.vue
AppHeader.vue
AppLogo.vue
AppLogoIcon.vue
AppShell.vue
AppSidebar.vue
AppSidebarHeader.vue
Breadcrumbs.vue
dashboard/DashboardFilters.vue
dashboard/DebugInfo.vue
dashboard/ExportMenu.vue
dashboard/FilterTags.vue
dashboard/LaboratoryFilters.vue
dashboard/ProductionChart.vue
dashboard/StockHistoryChart.vue
dashboard/StockLevelCards.vue
dashboard/WeightStatsCard.vue
DeleteUser.vue
document-preview/DocumentPreview.vue
document-preview/DocumentPreviewExample.vue
DocumentationButton.vue
DocumentationPanel.vue
EmptyState.vue
FormError.vue
Heading.vue
HeadingSmall.vue
Icon.vue
InputError.vue
maps/BoundaryImporter.vue
maps/FarmMap.vue
maps/FieldMap.vue
NavFooter.vue
NavMain.vue
NavUser.vue
OrderItemsForm.vue
PageHeader.vue
PlaceholderPattern.vue
TableActions.vue
TextLink.vue
Toast.vue
ui/accessible-select.vue
ui/accordion/Accordion.vue
ui/accordion/AccordionContent.vue
ui/accordion/AccordionItem.vue
ui/accordion/AccordionTrigger.vue
ui/alert/Alert.vue
ui/alert/AlertDescription.vue
ui/alert/AlertTitle.vue
ui/avatar/Avatar.vue
ui/avatar/AvatarFallback.vue
ui/avatar/AvatarImage.vue
ui/badge/Badge.vue
ui/breadcrumb/Breadcrumb.vue
ui/breadcrumb/BreadcrumbEllipsis.vue
ui/breadcrumb/BreadcrumbItem.vue
ui/breadcrumb/BreadcrumbLink.vue
ui/breadcrumb/BreadcrumbList.vue
ui/breadcrumb/BreadcrumbPage.vue
ui/breadcrumb/BreadcrumbSeparator.vue
ui/button/Button.vue
ui/calendar/calendar.vue
ui/card/Card.vue
ui/card/CardContent.vue
ui/card/CardDescription.vue
ui/card/CardFooter.vue
ui/card/CardHeader.vue
ui/card/CardTitle.vue
ui/chart/BarChart.vue
ui/chart/DoughnutChart.vue
ui/chart/LineChart.vue
ui/checkbox/Checkbox.vue
ui/collapsible/Collapsible.vue
ui/collapsible/CollapsibleContent.vue
ui/collapsible/CollapsibleTrigger.vue
ui/dialog/Dialog.vue
ui/dialog/DialogClose.vue
ui/dialog/DialogContent.vue
ui/dialog/DialogDescription.vue
ui/dialog/DialogFooter.vue
ui/dialog/DialogHeader.vue
ui/dialog/DialogScrollContent.vue
ui/dialog/DialogTitle.vue
ui/dialog/DialogTrigger.vue
ui/dropdown-menu/DropdownMenu.vue
ui/dropdown-menu/DropdownMenuCheckboxItem.vue
ui/dropdown-menu/DropdownMenuContent.vue
ui/dropdown-menu/DropdownMenuGroup.vue
ui/dropdown-menu/DropdownMenuItem.vue
ui/dropdown-menu/DropdownMenuLabel.vue
ui/dropdown-menu/DropdownMenuRadioGroup.vue
ui/dropdown-menu/DropdownMenuRadioItem.vue
ui/dropdown-menu/DropdownMenuSeparator.vue
ui/dropdown-menu/DropdownMenuShortcut.vue
ui/dropdown-menu/DropdownMenuSub.vue
ui/dropdown-menu/DropdownMenuSubContent.vue
ui/dropdown-menu/DropdownMenuSubTrigger.vue
ui/dropdown-menu/DropdownMenuTrigger.vue
ui/form/FormControl.vue
ui/form/FormDescription.vue
ui/form/FormItem.vue
ui/form/FormLabel.vue
ui/form/FormMessage.vue
ui/input/Input.vue
ui/label/Label.vue
ui/navigation-menu/NavigationMenu.vue
ui/navigation-menu/NavigationMenuContent.vue
ui/navigation-menu/NavigationMenuIndicator.vue
ui/navigation-menu/NavigationMenuItem.vue
ui/navigation-menu/NavigationMenuLink.vue
ui/navigation-menu/NavigationMenuList.vue
ui/navigation-menu/NavigationMenuTrigger.vue
ui/navigation-menu/NavigationMenuViewport.vue
ui/pagination/Pagination.vue
ui/pagination/PaginationEllipsis.vue
ui/pagination/PaginationFirst.vue
ui/pagination/PaginationLast.vue
ui/pagination/PaginationNext.vue
ui/pagination/PaginationPrev.vue
ui/popover/Popover.vue
ui/popover/PopoverContent.vue
ui/popover/PopoverTrigger.vue
ui/scroll-area/ScrollArea.vue
ui/scroll-area/ScrollBar.vue
ui/select/Select.vue
ui/select/SelectContent.vue
ui/select/SelectGroup.vue
ui/select/SelectItem.vue
ui/select/SelectItemText.vue
ui/select/SelectLabel.vue
ui/select/SelectScrollDownButton.vue
ui/select/SelectScrollUpButton.vue
ui/select/SelectSeparator.vue
ui/select/SelectTrigger.vue
ui/select/SelectValue.vue
ui/separator/Separator.vue
ui/sheet/Sheet.vue
ui/sheet/SheetClose.vue
ui/sheet/SheetContent.vue
ui/sheet/SheetDescription.vue
ui/sheet/SheetFooter.vue
ui/sheet/SheetHeader.vue
ui/sheet/SheetTitle.vue
ui/sheet/SheetTrigger.vue
ui/sidebar/Sidebar.vue
ui/sidebar/SidebarContent.vue
ui/sidebar/SidebarFooter.vue
ui/sidebar/SidebarGroup.vue
ui/sidebar/SidebarGroupAction.vue
ui/sidebar/SidebarGroupContent.vue
ui/sidebar/SidebarGroupLabel.vue
ui/sidebar/SidebarHeader.vue
ui/sidebar/SidebarInput.vue
ui/sidebar/SidebarInset.vue
ui/sidebar/SidebarMenu.vue
ui/sidebar/SidebarMenuAction.vue
ui/sidebar/SidebarMenuBadge.vue
ui/sidebar/SidebarMenuButton.vue
ui/sidebar/SidebarMenuButtonChild.vue
ui/sidebar/SidebarMenuItem.vue
ui/sidebar/SidebarMenuSkeleton.vue
ui/sidebar/SidebarMenuSub.vue
ui/sidebar/SidebarMenuSubButton.vue
ui/sidebar/SidebarMenuSubItem.vue
ui/sidebar/SidebarProvider.vue
ui/sidebar/SidebarRail.vue
ui/sidebar/SidebarSeparator.vue
ui/sidebar/SidebarTrigger.vue
ui/skeleton/Skeleton.vue
ui/switch/Switch.vue
ui/table/Table.vue
ui/table/TableBody.vue
ui/table/TableCaption.vue
ui/table/TableCell.vue
ui/table/TableEmpty.vue
ui/table/TableFooter.vue
ui/table/TableHead.vue
ui/table/TableHeader.vue
ui/table/TableRow.vue
ui/tabs/Tabs.vue
ui/tabs/TabsContent.vue
ui/tabs/TabsList.vue
ui/tabs/TabsTrigger.vue
ui/textarea/Textarea.vue
ui/toast/toast.vue
ui/toast/toaster.vue
ui/tooltip/Tooltip.vue
ui/tooltip/TooltipContent.vue
ui/tooltip/TooltipProvider.vue
ui/tooltip/TooltipTrigger.vue
UserInfo.vue
UserMenuContent.vue
weather/WeatherChart.vue
weather/WeatherDashboard.vue
weather/WeatherWidget.vue
```

## Controller Methods

### AnalyticsController
```php
public function index()
public function production()
public function sales()
public function quality()
public function financial()
```

### BaleController
```php
public function index(Request $request)
public function create(Request $request)
public function store(Request $request)
public function show(Bale $bale)
public function edit(Bale $bale)
public function update(Request $request, Bale $bale)
public function destroy(Bale $bale)
```

### ContainerController
```php
public function index(Request $request)
public function create()
public function store(Request $request)
public function show(Container $container)
public function edit(Container $container)
public function update(Request $request, Container $container)
public function destroy(Container $container)
public function addBales(Request $request, Container $container)
public function removeBale(Request $request, Container $container, Bale $bale)
```

### ContainerSampleController
```php
public function index()
public function create(Request $request)
public function store(Request $request)
public function show(ContainerSample $sample)
public function edit(ContainerSample $sample)
public function update(Request $request, ContainerSample $sample)
public function destroy(ContainerSample $sample)
public function createTestResult(ContainerSample $sample)
public function generateSampleCode(Request $request)
```

### Controller
```php
```

### CustomerController
```php
public function index()
public function orders()
public function pricing()
public function dashboard()
public function customerOrders()
public function products()
public function shipments()
public function invoices()
public function account()
```

### DashboardController
```php
public function __construct(StockLevelService $stockLevelService)
public function index(Request $request): Response
```

### DeleafingBatchController
```php
public function __construct(DeleafingStockService $deleafingStockService)
public function index()
public function create()
public function store(Request $request)
public function show(DeleafingBatch $batch)
public function edit(DeleafingBatch $batch)
public function update(Request $request, DeleafingBatch $batch)
public function manageBags(DeleafingBatch $batch)
public function addBag(Request $request, DeleafingBatch $batch)
public function removeBag(Request $request, DeleafingBatch $batch)
public function completeDeleafing(Request $request, DeleafingBatch $batch)
public function destroy(DeleafingBatch $batch)
public function startDeleafing(DeleafingBatch $batch)
public function finishDeleafing(DeleafingBatch $batch)
public function completeBagging(DeleafingBatch $batch)
public function addLeafBags(DeleafingBatch $batch)
public function storeLeafBag(Request $request, DeleafingBatch $batch)
```

### DriedBagController
```php
public function index(Request $request)
public function create()
public function store(Request $request)
public function show(DriedBag $driedBag)
public function edit(DriedBag $driedBag)
public function update(Request $request, DriedBag $driedBag)
public function destroy(DriedBag $driedBag)
```

### DriverController
```php
public function index()
public function create()
public function store(Request $request)
public function show(Driver $driver)
public function edit(Driver $driver)
public function update(Request $request, Driver $driver)
public function destroy(Driver $driver)
```

### DryerController
```php
public function index()
public function create()
public function store(Request $request)
public function show(Dryer $dryer)
public function edit(Dryer $dryer)
public function update(Request $request, Dryer $dryer)
public function destroy(Dryer $dryer)
```

### DryingBatchController
```php
public function __construct(DryingStockService $dryingStockService)
public function index(Request $request)
public function create()
public function store(Request $request)
public function show(DryingBatch $dryingBatch)
public function edit(DryingBatch $dryingBatch)
public function update(Request $request, DryingBatch $dryingBatch)
public function destroy(DryingBatch $dryingBatch)
public function addBags(DryingBatch $dryingBatch)
public function storeBag(Request $request, DryingBatch $dryingBatch)
public function startDrying(DryingBatch $dryingBatch)
public function finishDrying(DryingBatch $dryingBatch)
public function completeBagging(DryingBatch $dryingBatch)
```

### ExecutiveController
```php
public function dashboard()
public function reports()
```

### ExportInquiryController
```php
public function create()
public function store(Request $request)
public function thankYou()
```

### FactoryController
```php
public function index(): Response
public function create(Request $request): Response
public function store(Request $request): RedirectResponse
public function show(Factory $factory): Response
public function edit(Factory $factory): Response
public function update(Request $request, Factory $factory): RedirectResponse
public function destroy(Factory $factory): RedirectResponse
```

### FarmController
```php
public function index(Request $request): Response
public function create(): Response
public function store(StoreFarmRequest $request): RedirectResponse
public function show(Farm $farm): Response
public function edit(Farm $farm): Response
public function update(UpdateFarmRequest $request, Farm $farm): RedirectResponse
public function destroy(Farm $farm): RedirectResponse
```

### FarmingBlockController
```php
public function index(): Response
public function create(): Response
public function store(Request $request): RedirectResponse
public function show(FarmingBlock $farmingBlock): Response
public function edit(FarmingBlock $farmingBlock): Response
public function update(Request $request, FarmingBlock $farmingBlock): RedirectResponse
public function destroy(FarmingBlock $farmingBlock): RedirectResponse
```

### FieldController
```php
public function index(Request $request): Response
public function create(): Response
public function store(Request $request): RedirectResponse
public function show(Field $field): Response
public function edit(Field $field): Response
public function update(Request $request, Field $field): RedirectResponse
public function destroy(Field $field): RedirectResponse
```

### HarvestBatchController
```php
public function index(Request $request)
public function create()
public function store(Request $request)
public function show(HarvestBatch $harvestBatch)
public function edit(HarvestBatch $harvestBatch)
public function update(Request $request, HarvestBatch $harvestBatch)
public function destroy(HarvestBatch $harvestBatch)
public function importCsv(Request $request): RedirectResponse
```

### HarvestController
```php
public function index(Request $request): Response
public function create(): Response
public function store(StoreHarvestRequest $request): RedirectResponse
public function show(Harvest $harvest): Response
public function edit(Harvest $harvest): Response
public function update(UpdateHarvestRequest $request, Harvest $harvest): RedirectResponse
public function destroy(Harvest $harvest): RedirectResponse
```

### LaboratoryController
```php
public function index(): Response
public function create(): Response
public function store(Request $request): RedirectResponse
public function show(Laboratory $laboratory): Response
public function edit(Laboratory $laboratory): Response
public function update(Request $request, Laboratory $laboratory): RedirectResponse
public function destroy(Laboratory $laboratory): RedirectResponse
```

### LaboratoryReportController
```php
public function index()
```

### LeafBagController
```php
public function index()
public function create(DeleafingBatch $batch)
public function store(Request $request, DeleafingBatch $batch)
public function show(LeafBag $leafBag)
public function edit(LeafBag $leafBag)
public function update(Request $request, LeafBag $leafBag)
public function destroy(LeafBag $leafBag)
```

### OrderController
```php
public function index()
public function create()
public function store(Request $request)
public function show(Order $order)
public function edit(Order $order)
public function update(Request $request, Order $order)
public function destroy(Order $order)
```

### OrganisationController
```php
public function index(Request $request): Response
public function create(): Response
public function store(StoreOrganisationRequest $request): RedirectResponse
public function show(Organisation $organisation): Response
public function edit(Organisation $organisation): Response
public function update(Request $request, Organisation $organisation): RedirectResponse
public function destroy(Organisation $organisation): RedirectResponse
```

### PreShipmentSampleController
```php
public function __construct(PreShipmentSampleService $preShipmentSampleService)
public function index()
public function create()
public function store(Request $request)
public function show(PreShipmentSample $preShipmentSample)
public function selectBales(PreShipmentSample $preShipmentSample)
public function storeBales(Request $request, PreShipmentSample $preShipmentSample)
public function storeTestResult(Request $request, PreShipmentSample $preShipmentSample)
public function update(Request $request, PreShipmentSample $preShipmentSample)
public function destroy(PreShipmentSample $preShipmentSample)
```

### ProductController
```php
public function index(Request $request)
public function create()
public function store(Request $request)
public function show(Product $product)
public function edit(Product $product)
public function update(Request $request, Product $product)
public function destroy(Product $product)
```

### QrCodeController
```php
public function generate(Request $request)
```

### RoleController
```php
public function index()
public function store(Request $request)
public function update(Request $request, Role $role)
public function destroy(Role $role)
```

### SalesController
```php
public function index()
public function orders()
public function shipments()
public function invoices()
```

### SampleController
```php
public function index(): Response
public function create(): Response
public function store(Request $request): RedirectResponse
public function show(Sample $sample): Response
public function edit(Sample $sample): Response
public function update(Request $request, Sample $sample): RedirectResponse
public function destroy(Sample $sample): RedirectResponse
public function generateCode(Request $request): \Illuminate\Http\JsonResponse
```

### SettingsController
```php
public function index()
public function roles()
public function system()
```

### StockLevelController
```php
public function __construct(StockLevelService $stockLevelService)
public function index(): Response
public function create(): Response
public function store(Request $request): RedirectResponse
public function show(StockLevel $stockLevel): Response
public function edit(StockLevel $stockLevel): Response
public function update(Request $request, StockLevel $stockLevel): RedirectResponse
public function destroy(StockLevel $stockLevel): RedirectResponse
```

### TestController
```php
```

### TestReportController
```php
public function create(Request $request): Response
public function store(Request $request): RedirectResponse
public function show(TestReport $testReport)
public function destroy(TestReport $testReport): RedirectResponse
```

### TestResultController
```php
public function index(): Response
public function create(): Response
public function store(Request $request): RedirectResponse
public function show(TestResult $testResult): Response
public function edit(TestResult $testResult): Response
public function update(Request $request, TestResult $testResult): RedirectResponse
public function destroy(TestResult $testResult): RedirectResponse
```

### TransportBagController
```php
public function store(Request $request, TransportShipment $shipment)
public function storeBatch(Request $request, TransportShipment $shipment)
public function update(Request $request, TransportBag $bag)
public function addDriedBag(Request $request, TransportShipment $shipment)
public function addMultipleDriedBags(Request $request, TransportShipment $shipment)
public function destroy(TransportBag $bag)
```

### TransportShipmentController
```php
public function __construct(DryingStockService $dryingStockService)
public function index()
public function create()
public function store(Request $request)
public function show(TransportShipment $shipment)
public function edit(TransportShipment $shipment)
public function update(Request $request, TransportShipment $shipment)
public function manageBags(TransportShipment $shipment)
public function destroy(TransportShipment $shipment)
public function markBagsAsReceived(TransportShipment $shipment)
```

### UserManagementController
```php
public function __construct()
public function index(): Response
public function create(): Response
public function store(Request $request): RedirectResponse
public function show(string $user): Response
public function edit(string $user): Response
public function update(Request $request, string $user): RedirectResponse
public function destroy(string $user): RedirectResponse
public function approve(string $user): RedirectResponse
public function reject(string $user): RedirectResponse
```

### VehicleController
```php
public function index()
public function create()
public function store(Request $request)
public function show(Vehicle $vehicle)
public function edit(Vehicle $vehicle)
public function update(Request $request, Vehicle $vehicle)
public function destroy(Vehicle $vehicle)
```

### WeatherDataController
```php
public function farmWeather(Farm $farm): InertiaResponse
public function stationWeather(WeatherStation $weatherStation): InertiaResponse
public function dateRange(Request $request, WeatherStation $weatherStation): InertiaResponse
public function rainfallReport(Request $request, WeatherStation $weatherStation = null): InertiaResponse
public function temperatureReport(Request $request, WeatherStation $weatherStation = null): InertiaResponse
public function humidityReport(Request $request, WeatherStation $weatherStation = null): InertiaResponse
public function windReport(Request $request, WeatherStation $weatherStation = null): InertiaResponse
public function irrigationReport(Request $request, WeatherStation $weatherStation = null): InertiaResponse
public function reports(Request $request): InertiaResponse
public function showIrrigationReport(Request $request): InertiaResponse
public function downloadReport(WeatherReport $report)
public function deleteReport(WeatherReport $report): RedirectResponse
public function exportHumidityReportPdf(Request $request): Response|StreamedResponse
public function exportTemperatureReportPdf(Request $request): Response|StreamedResponse
public function exportRainfallReportPdf(Request $request): Response|StreamedResponse
public function exportWindReportPdf(Request $request): Response|StreamedResponse
public function exportIrrigationReportPdf(Request $request): Response|StreamedResponse
public function showWindReport(Request $request): InertiaResponse
```

### WeatherReportsController
```php
public function index(): Response
```

### WeatherStationController
```php
public function __construct(WeatherStationService $weatherStationService)
public function index(): Response
public function create(): Response
public function store(Request $request): RedirectResponse
public function show(WeatherStation $weatherStation): Response
public function edit(WeatherStation $weatherStation): Response
public function update(Request $request, WeatherStation $weatherStation): RedirectResponse
public function destroy(WeatherStation $weatherStation): RedirectResponse
public function sync(WeatherStation $weatherStation): RedirectResponse
public function backfill(Request $request, WeatherStation $weatherStation): RedirectResponse
```

## Validation Rules

### Form Request Classes
```
StoreFarmRequest.php
StoreHarvestRequest.php
StoreOrganisationRequest.php
UpdateFarmRequest.php
UpdateHarvestRequest.php
```

## Events and Listeners

### Events
```
HarvestDeleafedEvent.php
HarvestDriedEvent.php
```

### Listeners
```
UpdateStockOnHarvestDeleafed.php
UpdateStockOnHarvestDried.php
```

## Summary Statistics

- Total Models:       40
- Total Controllers:       55
- Total Migrations:       90
- Total Vue Components:      368
- Total Services:        8
