# SteviaSphere V2 Rebuild Context

## Reference Codebase Location
The legacy codebase is located at: `../steviasphere-legacy/`
Use it as a reference for business logic, but implement with improved architecture.

## Core Architecture Principles

### 1. API-First Design
- All functionality exposed via RESTful API
- API versioning from day one (`/api/v1/`)
- Optional GraphQL for complex queries
- Consistent response formats

### 2. Service Layer Pattern
```php
// Instead of legacy approach:
// app/Http/Controllers/HarvestBatchController.php (business logic in controller)

// New approach:
app/Domain/Farming/Services/HarvestService.php      // Business logic
app/Http/Controllers/Api/V1/HarvestController.php   // HTTP handling only
app/Infrastructure/Repositories/HarvestRepository.php // Data access
```

### 3. Repository Pattern
- All database queries through repositories
- No Eloquent queries in controllers or services
- Interfaces for all repositories
- Easy to swap data sources

### 4. Event-Driven Architecture
```php
// Events for cross-module communication
app/Domain/Farming/Events/HarvestCompleted.php
app/Domain/Processing/Listeners/CreateDryingBatch.php
app/Domain/Stock/Listeners/UpdateStockLevels.php
```

### 5. Multi-Portal Architecture
```
Admin Portal    → Full system access
Customer Portal → Orders, shipments, documents
Grower Portal   → Deliveries, tests, payments  
Shareholder Portal → Certificates, reports, dividends
```

## Domain Structure

### Core Domains

#### 1. Farming Domain
- **Entities**: Farm, Field, Harvest, HarvestBatch
- **Services**: HarvestService, FieldManagementService
- **Events**: HarvestCreated, BatchDelivered
- **Reference**: `../steviasphere-legacy/app/Models/[Farm|Field|Harvest]*.php`

#### 2. Processing Domain
- **Entities**: DryingBatch, DriedBag, DeleafingBatch, Bale
- **Services**: DryingService, DeleafingService
- **Events**: DryingCompleted, BaleCreated
- **Reference**: `../steviasphere-legacy/app/Models/[Drying|Deleafing|Bale]*.php`

#### 3. Factory Domain
- **Entities**: Factory, Container, TransportShipment
- **Services**: ContainerService, ShipmentService
- **Events**: ContainerFilled, ShipmentDispatched
- **Reference**: `../steviasphere-legacy/app/Models/[Factory|Container|Transport]*.php`

#### 4. Quality Domain
- **Entities**: Laboratory, Sample, TestReport, TestResult
- **Services**: QualityControlService, CertificateService
- **Events**: TestCompleted, CertificateIssued
- **Reference**: `../steviasphere-legacy/app/Models/[Laboratory|Sample|Test]*.php`

#### 5. Customer Domain
- **Entities**: Customer, Order, OrderItem
- **Services**: OrderService, CustomerService
- **Events**: OrderPlaced, OrderShipped
- **Reference**: `../steviasphere-legacy/app/Models/[Customer|Order]*.php`

#### 6. Stock Domain
- **Entities**: StockLevel, StockMovement
- **Services**: StockService, InventoryService
- **Events**: StockMoved, LowStockAlert
- **Reference**: `../steviasphere-legacy/app/Models/Stock*.php`

## Portal-Specific Requirements

### Admin Portal
- Full CRUD for all entities
- System configuration
- User management
- Reporting and analytics
- Approval workflows

### Customer Portal
```php
// Scoped access only to customer's data
$orders = $orderRepository->findByCustomer($customerId);
$shipments = $shipmentRepository->findByCustomer($customerId);
$documents = $documentRepository->findByCustomer($customerId);
```

### Grower Portal
```php
// Access to grower-specific data
$deliveries = $harvestBatchRepository->findByGrower($growerId);
$testResults = $testResultRepository->findByGrower($growerId);
$payments = $paymentRepository->findByGrower($growerId);
```

### Shareholder Portal
```php
// Read-only access to company data
$certificates = $shareRepository->findByShareholder($shareholderId);
$dividends = $dividendRepository->findByShareholder($shareholderId);
$reports = $reportRepository->getPublicReports();
```

## Implementation Patterns

### Controller Pattern
```php
// API Controller - Thin, delegates to service
class HarvestController extends Controller
{
    public function __construct(
        private HarvestService $service,
        private HarvestResource $resource
    ) {}

    public function index(IndexRequest $request): JsonResponse
    {
        $harvests = $this->service->paginate($request->validated());
        return $this->resource->collection($harvests);
    }
}
```

### Service Pattern
```php
// Service - Contains business logic
class HarvestService
{
    public function __construct(
        private HarvestRepository $repository,
        private EventDispatcher $events
    ) {}

    public function create(array $data): Harvest
    {
        $harvest = $this->repository->create($data);
        $this->events->dispatch(new HarvestCreated($harvest));
        return $harvest;
    }
}
```

### Repository Pattern
```php
// Repository - Data access only
class HarvestRepository implements HarvestRepositoryInterface
{
    public function findByField(int $fieldId): Collection
    {
        return Harvest::where('field_id', $fieldId)
            ->with(['batches', 'field'])
            ->orderBy('harvest_date', 'desc')
            ->get();
    }
}
```

## Frontend Architecture

### Component Structure
```vue
<!-- Composition API with TypeScript -->
<script setup lang="ts">
import { useHarvest } from '@/composables/useHarvest'
import { HarvestForm } from '@/components/forms'
import type { Harvest } from '@/types'

const { harvests, createHarvest } = useHarvest()
</script>
```

### Shared Components
- Use ShadCN-Vue for UI components
- Create domain-specific components
- Portal-specific layouts and navigation

## API Design

### RESTful Endpoints
```
GET    /api/v1/harvests          # List with pagination
POST   /api/v1/harvests          # Create
GET    /api/v1/harvests/{id}     # Show
PUT    /api/v1/harvests/{id}     # Update
DELETE /api/v1/harvests/{id}     # Delete

# Nested resources
GET    /api/v1/harvests/{id}/batches
POST   /api/v1/harvests/{id}/batches
```

### Response Format
```json
{
    "success": true,
    "data": {
        "id": 1,
        "field_id": 5,
        "harvest_date": "2024-01-15",
        "wet_weight": 500.50
    },
    "meta": {
        "timestamp": "2024-01-15T10:30:00Z",
        "version": "1.0"
    }
}
```

## Authentication & Authorization

### Multi-Auth Setup
```php
// config/auth.php
'guards' => [
    'admin' => ['driver' => 'session', 'provider' => 'users'],
    'customer' => ['driver' => 'sanctum', 'provider' => 'customers'],
    'grower' => ['driver' => 'sanctum', 'provider' => 'growers'],
    'shareholder' => ['driver' => 'sanctum', 'provider' => 'shareholders'],
]
```

### Permission Structure
```php
// Using Spatie Permission
$admin->givePermissionTo('manage-all');
$customer->givePermissionTo('view-own-orders', 'view-own-shipments');
$grower->givePermissionTo('view-own-deliveries', 'view-own-tests');
$shareholder->givePermissionTo('view-reports', 'view-certificates');
```

## Testing Strategy

### Unit Tests
```php
// tests/Unit/Services/HarvestServiceTest.php
test('harvest service creates harvest and dispatches event', function () {
    $service = new HarvestService($repository, $events);
    $harvest = $service->create($data);
    
    expect($harvest)->toBeInstanceOf(Harvest::class);
    Event::assertDispatched(HarvestCreated::class);
});
```

### Feature Tests
```php
// tests/Feature/Api/HarvestApiTest.php
test('api returns paginated harvests', function () {
    Harvest::factory()->count(25)->create();
    
    $response = $this->getJson('/api/v1/harvests');
    
    $response->assertOk()
        ->assertJsonCount(20, 'data')
        ->assertJsonStructure(['data', 'links', 'meta']);
});
```

## Migration from Legacy

### When Referencing Legacy Code:
1. **Extract business rules** - Keep the logic, improve the implementation
2. **Maintain data relationships** - Keep foreign keys and associations
3. **Preserve validation rules** - Copy validation but organize better
4. **Keep test scenarios** - Rewrite tests but maintain coverage

### What to Improve:
1. **Fat controllers** → Thin controllers + Services
2. **Direct DB queries** → Repository pattern
3. **Mixed concerns** → Single Responsibility
4. **No API** → API-first approach
5. **Single auth** → Multi-portal auth

## AI Prompting Guidelines

### Effective Prompts for Rebuild:
```
"I'm rebuilding the harvest batch feature.
Legacy code: ../steviasphere-legacy/app/Http/Controllers/HarvestBatchController.php
New location: app/Domain/Farming/

Create:
1. Service class with business logic
2. Repository for data access
3. API controller
4. API resource
5. Feature tests

Follow patterns in REBUILD_CONTEXT.md"
```

### Reference Pattern:
Always provide:
1. Legacy file path for reference
2. New file location
3. Specific patterns to follow
4. Testing requirements

## Common Patterns Library

### Data Transfer Objects (DTOs)
```php
class CreateHarvestData
{
    public function __construct(
        public readonly int $fieldId,
        public readonly Carbon $harvestDate,
        public readonly float $wetWeight,
        public readonly ?string $notes
    ) {}
    
    public static function fromRequest(Request $request): self
    {
        return new self(
            fieldId: $request->field_id,
            harvestDate: Carbon::parse($request->harvest_date),
            wetWeight: $request->wet_weight,
            notes: $request->notes
        );
    }
}
```

### Action Classes
```php
class ProcessHarvestBatch
{
    public function execute(HarvestBatch $batch): void
    {
        DB::transaction(function () use ($batch) {
            $this->updateBatchStatus($batch);
            $this->createStockMovement($batch);
            $this->notifyStakeholders($batch);
        });
    }
}
```

## Performance Considerations

### Database Optimization
- Use eager loading for relationships
- Implement query scopes for common filters
- Use database indexes on foreign keys
- Consider read/write splitting

### Caching Strategy
- Cache API responses with tags
- Use Redis for session storage
- Implement query result caching
- Cache expensive calculations

### Frontend Optimization
- Lazy load portal-specific code
- Use Vite for bundling
- Implement virtual scrolling for large lists
- Optimize images and assets

## Security Requirements

### API Security
- Rate limiting per endpoint
- API key authentication for external access
- CORS configuration per portal
- Input validation and sanitization

### Data Security
- Encrypt sensitive data at rest
- Use HTTPS everywhere
- Implement audit logging
- Regular security scans

## Documentation Standards

### Code Documentation
- PHPDoc for all public methods
- TypeScript interfaces for all data structures
- README in each domain folder
- API documentation with examples

### User Documentation
- Portal-specific user guides
- API documentation for integrations
- Video tutorials for complex features
- FAQ section

Remember: The legacy code is your specification. Extract the "what" but improve the "how".