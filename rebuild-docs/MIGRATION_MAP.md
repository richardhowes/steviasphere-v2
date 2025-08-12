# SteviaSphere Migration Map

## Overview
This document maps the legacy system structure to the new architecture, providing a clear reference for rebuilding each component.

## Model Migration Map

### Farming Domain

| Legacy Model | New Model | Key Changes |
|--------------|-----------|-------------|
| `app/Models/Farm.php` | `app/Domain/Farming/Models/Farm.php` | Add UUID, soft deletes |
| `app/Models/Field.php` | `app/Domain/Farming/Models/Field.php` | Add GeoJSON boundaries, weather station link |
| `app/Models/Harvest.php` | `app/Domain/Farming/Models/Harvest.php` | Remove, functionality moved to HarvestBatch |
| `app/Models/HarvestBatch.php` | `app/Domain/Farming/Models/HarvestBatch.php` | Enhanced with harvest data, QR codes |
| `app/Models/FarmingBlock.php` | Deprecated | Merged into Field model |

### Processing Domain

| Legacy Model | New Model | Key Changes |
|--------------|-----------|-------------|
| `app/Models/DryingBatch.php` | `app/Domain/Processing/Models/DryingBatch.php` | Add stage tracking, quality metrics |
| `app/Models/DriedBag.php` | `app/Domain/Processing/Models/DriedBag.php` | Add unique QR per bag |
| `app/Models/Dryer.php` | `app/Domain/Processing/Models/Dryer.php` | Add capacity tracking, maintenance log |
| `app/Models/DeleafingBatch.php` | `app/Domain/Processing/Models/DeleafingBatch.php` | Add multi-stage processing |
| `app/Models/LeafBag.php` | Deprecated | Merged into DriedBag |

### Factory Domain

| Legacy Model | New Model | Key Changes |
|--------------|-----------|-------------|
| `app/Models/Bale.php` | `app/Domain/Factory/Models/Bale.php` | Add compression ratio, grade |
| `app/Models/Container.php` | `app/Domain/Factory/Models/Container.php` | Add manifest generation, seal tracking |
| `app/Models/Factory.php` | `app/Domain/Factory/Models/Factory.php` | Add production capacity, zones |
| `app/Models/TransportShipment.php` | `app/Domain/Logistics/Models/Shipment.php` | Enhanced tracking, documents |

### Quality Domain

| Legacy Model | New Model | Key Changes |
|--------------|-----------|-------------|
| `app/Models/Laboratory.php` | `app/Domain/Quality/Models/Laboratory.php` | Add accreditation info |
| `app/Models/Sample.php` | `app/Domain/Quality/Models/Sample.php` | Add chain of custody |
| `app/Models/TestReport.php` | `app/Domain/Quality/Models/TestReport.php` | Add digital signatures |
| `app/Models/TestResult.php` | `app/Domain/Quality/Models/TestResult.php` | Add measurement uncertainty |
| `app/Models/TestType.php` | `app/Domain/Quality/Models/TestType.php` | Add method references |

### Customer Domain

| Legacy Model | New Model | Key Changes |
|--------------|-----------|-------------|
| `app/Models/Customer.php` | `app/Domain/Customer/Models/Customer.php` | Add portal access, credit limits |
| `app/Models/Order.php` | `app/Domain/Customer/Models/Order.php` | Add workflow states, approvals |
| `app/Models/OrderItem.php` | `app/Domain/Customer/Models/OrderItem.php` | Add batch allocation |
| `app/Models/Product.php` | `app/Domain/Customer/Models/Product.php` | Add specifications, grades |

## Controller Migration Map

### API Controllers

| Legacy Controller | New API Controller | Portal Controllers |
|-------------------|-------------------|-------------------|
| `HarvestBatchController` | `Api/V1/HarvestBatchController` | `Admin/HarvestBatchController`<br>`Grower/DeliveryController` |
| `DryingBatchController` | `Api/V1/DryingBatchController` | `Admin/DryingBatchController` |
| `BaleController` | `Api/V1/BaleController` | `Admin/BaleController` |
| `ContainerController` | `Api/V1/ContainerController` | `Admin/ContainerController`<br>`Customer/ShipmentController` |
| `CustomerController` | `Api/V1/CustomerController` | `Admin/CustomerController`<br>`Customer/ProfileController` |
| `OrderController` | `Api/V1/OrderController` | `Admin/OrderController`<br>`Customer/OrderController` |
| `SampleController` | `Api/V1/SampleController` | `Admin/SampleController`<br>`Customer/CertificateController` |

## Service Layer Map

### New Service Classes (No Legacy Equivalent)

| Service | Purpose | Repository |
|---------|---------|------------|
| `HarvestService` | Harvest batch operations | `HarvestBatchRepository` |
| `DryingService` | Drying process management | `DryingBatchRepository` |
| `QualityControlService` | Testing and certification | `TestReportRepository` |
| `OrderService` | Order processing workflow | `OrderRepository` |
| `InventoryService` | Stock level management | `StockLevelRepository` |
| `ShipmentService` | Logistics coordination | `ShipmentRepository` |

### Legacy Service Refactoring

| Legacy Service | New Service | Changes |
|----------------|-------------|---------|
| `StockService` | `InventoryService` | Split into domain-specific services |
| `QrCodeService` | `TraceabilityService` | Enhanced with blockchain option |
| `WeatherStationService` | `EnvironmentalService` | Add predictive analytics |

## Database Migration Map

### Table Renaming

| Old Table | New Table | Notes |
|-----------|-----------|-------|
| `farming_blocks` | `fields` | Already migrated in legacy |
| `leaf_bags` | `dried_bags` | Consolidated naming |
| `transport_shipments` | `shipments` | Simplified naming |
| `container_customer` | `container_allocations` | Clearer purpose |

### New Tables

| Table | Purpose |
|-------|---------|
| `portal_sessions` | Multi-portal authentication |
| `audit_logs` | Comprehensive audit trail |
| `notifications` | User notifications |
| `webhooks` | External integrations |
| `api_keys` | API authentication |
| `share_certificates` | Shareholder management |
| `dividends` | Dividend tracking |
| `grower_accounts` | Grower financial records |

### Column Changes

| Table | Old Column | New Column | Type Change |
|-------|------------|------------|-------------|
| All tables | `id` | `id` + `uuid` | Add UUID for external reference |
| `users` | `workos_id` | `external_auth_id` | Generic external auth |
| `harvests` | `wet_weight` | `weight_wet` | Naming convention |
| `harvests` | `dry_weight` | `weight_dry` | Naming convention |
| `orders` | `total_amount` | `amount_total` | Naming convention |

## Route Migration Map

### Web Routes to API Routes

| Legacy Route | New API Route | Method |
|--------------|---------------|---------|
| `GET /harvest-batches` | `GET /api/v1/harvest-batches` | Index |
| `POST /harvest-batches` | `POST /api/v1/harvest-batches` | Store |
| `GET /harvest-batches/{id}` | `GET /api/v1/harvest-batches/{id}` | Show |
| `PUT /harvest-batches/{id}` | `PUT /api/v1/harvest-batches/{id}` | Update |
| `DELETE /harvest-batches/{id}` | `DELETE /api/v1/harvest-batches/{id}` | Destroy |

### Portal-Specific Routes

| Purpose | Admin Route | Customer Route | Grower Route |
|---------|-------------|---------------|--------------|
| Dashboard | `/admin/dashboard` | `/customer/dashboard` | `/grower/dashboard` |
| Orders | `/admin/orders` | `/customer/orders` | N/A |
| Deliveries | `/admin/harvest-batches` | N/A | `/grower/deliveries` |
| Reports | `/admin/reports` | `/customer/certificates` | `/grower/test-results` |

## Frontend Component Migration

### Vue Component Mapping

| Legacy Component | New Shared Component | Portal Components |
|------------------|---------------------|-------------------|
| `pages/HarvestBatches/Index.vue` | `shared/tables/DataTable.vue` | `admin/pages/harvests/Index.vue`<br>`grower/pages/deliveries/Index.vue` |
| `pages/Dashboard.vue` | `shared/charts/ChartWidget.vue` | `admin/pages/Dashboard.vue`<br>`customer/pages/Dashboard.vue`<br>`grower/pages/Dashboard.vue` |
| `components/ui/*` | `shared/ui/*` | Used across all portals |

### Composable Migration

| Legacy Pattern | New Composable |
|----------------|----------------|
| Props drilling | `useHarvestStore()` |
| Direct API calls | `useApi()` |
| Form handling | `useForm()` |
| Table state | `useDataTable()` |

## Configuration Migration

### Environment Variables

| Legacy | New | Purpose |
|--------|-----|---------|
| `USE_LARAVEL_AUTH` | `AUTH_DRIVER` | Multi-auth support |
| `WORKOS_API_KEY` | `EXTERNAL_AUTH_KEY` | Generic external auth |
| N/A | `API_VERSION` | API versioning |
| N/A | `PORTAL_DOMAIN_ADMIN` | Portal URLs |
| N/A | `PORTAL_DOMAIN_CUSTOMER` | Portal URLs |
| N/A | `PORTAL_DOMAIN_GROWER` | Portal URLs |

### Config Files

| Legacy Config | New Config | Changes |
|---------------|------------|---------|
| `config/app.php` | `config/app.php` | Add portal configurations |
| N/A | `config/portals.php` | Portal-specific settings |
| N/A | `config/api.php` | API versioning, rate limits |
| `config/services.php` | `config/integrations.php` | External service configs |

## Event Migration Map

### Legacy Events to New Events

| Legacy Pattern | New Event | Listeners |
|----------------|-----------|-----------|
| Direct DB update | `HarvestBatchCreated` | `UpdateFieldStatistics`<br>`NotifyFarmManager`<br>`CreateStockMovement` |
| Manual stock update | `StockMovementCreated` | `UpdateStockLevels`<br>`CheckReorderPoints`<br>`LogInventoryChange` |
| Status change | `OrderStatusChanged` | `NotifyCustomer`<br>`UpdateShipmentQueue`<br>`GenerateInvoice` |

### New Event Streams

| Domain | Events |
|--------|--------|
| Farming | `FieldCreated`, `HarvestScheduled`, `HarvestCompleted` |
| Processing | `DryingStarted`, `DryingCompleted`, `BaleCreated` |
| Quality | `SampleReceived`, `TestCompleted`, `CertificateIssued` |
| Logistics | `ContainerSealed`, `ShipmentDispatched`, `DeliveryConfirmed` |
| Financial | `PaymentReceived`, `InvoiceGenerated`, `DividendDeclared` |

## Permission Migration

### Role Mapping

| Legacy Role | New Roles | Permissions |
|-------------|-----------|-------------|
| Admin | Super Admin | `*` (all permissions) |
| Manager | Organization Admin | `manage-organization` |
| User | Farm Manager | `manage-farms`, `view-reports` |
| User | Lab Manager | `manage-quality`, `approve-tests` |
| User | Warehouse Manager | `manage-inventory`, `manage-shipments` |
| N/A | Customer | `view-own-orders`, `download-documents` |
| N/A | Grower | `view-own-deliveries`, `view-own-payments` |
| N/A | Shareholder | `view-reports`, `view-certificates` |

## Testing Migration

### Test Structure

| Legacy Test | New Test Location | Type |
|-------------|-------------------|------|
| `tests/Feature/HarvestWorkflowTest.php` | `tests/Feature/Api/HarvestApiTest.php` | API Test |
| N/A | `tests/Unit/Services/HarvestServiceTest.php` | Unit Test |
| N/A | `tests/Integration/HarvestWorkflowTest.php` | Integration |
| N/A | `tests/Portal/Grower/DeliveryTest.php` | Portal Test |

## Data Migration Scripts

### Migration Order
1. Organizations and users
2. Farms and fields  
3. Harvests and batches
4. Processing records
5. Quality data
6. Customers and orders
7. Stock levels
8. Financial records

### Sample Migration Script
```php
// database/migrations/data/001_migrate_farms.php
class MigrateFarms
{
    public function migrate()
    {
        $legacyFarms = DB::connection('legacy')->table('farms')->get();
        
        foreach ($legacyFarms as $farm) {
            Farm::create([
                'id' => $farm->id,
                'uuid' => Str::uuid(),
                'organisation_id' => $farm->organisation_id,
                'name' => $farm->name,
                'code' => $farm->farm_code,
                'location' => $farm->location,
                'created_at' => $farm->created_at,
                'updated_at' => $farm->updated_at,
            ]);
        }
    }
}
```

## Deployment Migration

### Infrastructure Changes

| Legacy | New | Purpose |
|--------|-----|---------|
| Single server | Load balanced servers | Scalability |
| Local storage | S3/Cloud storage | Document storage |
| Basic queue | Redis queue | Background jobs |
| No cache | Redis cache | Performance |
| No websockets | Pusher/Soketi | Real-time updates |

## Migration Checklist

- [ ] Set up new project structure
- [ ] Create base models with relationships
- [ ] Implement service layer
- [ ] Build API endpoints
- [ ] Create portal routes
- [ ] Migrate frontend components
- [ ] Set up authentication
- [ ] Configure permissions
- [ ] Write tests
- [ ] Create data migration scripts
- [ ] Document API
- [ ] Set up CI/CD
- [ ] Configure monitoring
- [ ] Plan rollout strategy

## Rollback Plan

In case of issues during migration:
1. Keep legacy system running in parallel
2. Implement feature flags for gradual rollout
3. Maintain data sync between systems
4. Have rollback scripts ready
5. Document rollback procedures

## Success Metrics

- All legacy features available in new system
- API response time < 200ms
- Test coverage > 80%
- Zero data loss during migration
- User adoption > 90% within 30 days