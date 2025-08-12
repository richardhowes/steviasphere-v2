# SteviaSphere API Specification

## API Overview

Base URL: `https://api.steviasphere.com`
Version: v1
Format: JSON
Authentication: Bearer Token (JWT/Sanctum)

## Authentication Endpoints

### Multi-Portal Authentication
```
POST /api/v1/auth/login
POST /api/v1/auth/logout
POST /api/v1/auth/refresh
POST /api/v1/auth/register (admin only)
GET  /api/v1/auth/user
```

### Portal-Specific Entry Points
```
POST /api/v1/portal/admin/login
POST /api/v1/portal/customer/login
POST /api/v1/portal/grower/login
POST /api/v1/portal/shareholder/login
```

## Core Resource APIs

### 1. Farming Operations

#### Farms
```
GET    /api/v1/farms                    # List all farms
POST   /api/v1/farms                    # Create farm
GET    /api/v1/farms/{id}               # Get farm details
PUT    /api/v1/farms/{id}               # Update farm
DELETE /api/v1/farms/{id}               # Delete farm
GET    /api/v1/farms/{id}/fields        # Get farm's fields
GET    /api/v1/farms/{id}/statistics    # Get farm statistics
```

#### Fields
```
GET    /api/v1/fields                   # List all fields
POST   /api/v1/fields                   # Create field
GET    /api/v1/fields/{id}              # Get field details
PUT    /api/v1/fields/{id}              # Update field
DELETE /api/v1/fields/{id}              # Delete field
GET    /api/v1/fields/{id}/harvests     # Get field's harvests
POST   /api/v1/fields/{id}/boundaries   # Update field boundaries (GeoJSON)
```

#### Harvests
```
GET    /api/v1/harvests                 # List harvests
POST   /api/v1/harvests                 # Create harvest
GET    /api/v1/harvests/{id}            # Get harvest details
PUT    /api/v1/harvests/{id}            # Update harvest
DELETE /api/v1/harvests/{id}            # Delete harvest
POST   /api/v1/harvests/bulk-import     # Import from CSV
```

#### Harvest Batches
```
GET    /api/v1/harvest-batches          # List batches
POST   /api/v1/harvest-batches          # Create batch
GET    /api/v1/harvest-batches/{id}     # Get batch details
PUT    /api/v1/harvest-batches/{id}     # Update batch
DELETE /api/v1/harvest-batches/{id}     # Delete batch
POST   /api/v1/harvest-batches/{id}/deliver # Mark as delivered
```

### 2. Processing Operations

#### Drying Batches
```
GET    /api/v1/drying-batches           # List drying batches
POST   /api/v1/drying-batches           # Create drying batch
GET    /api/v1/drying-batches/{id}      # Get batch details
PUT    /api/v1/drying-batches/{id}      # Update batch
POST   /api/v1/drying-batches/{id}/complete # Mark as complete
GET    /api/v1/drying-batches/{id}/bags # Get dried bags
```

#### Dried Bags
```
GET    /api/v1/dried-bags               # List dried bags
POST   /api/v1/dried-bags               # Create dried bag
GET    /api/v1/dried-bags/{id}          # Get bag details
PUT    /api/v1/dried-bags/{id}          # Update bag
POST   /api/v1/dried-bags/{id}/qr-code  # Generate QR code
```

#### Deleafing Batches
```
GET    /api/v1/deleafing-batches        # List deleafing batches
POST   /api/v1/deleafing-batches        # Create batch
GET    /api/v1/deleafing-batches/{id}   # Get batch details
PUT    /api/v1/deleafing-batches/{id}   # Update batch
POST   /api/v1/deleafing-batches/{id}/process # Process batch
GET    /api/v1/deleafing-batches/{id}/bales # Get produced bales
```

### 3. Factory Operations

#### Bales
```
GET    /api/v1/bales                    # List bales
POST   /api/v1/bales                    # Create bale
GET    /api/v1/bales/{id}               # Get bale details
PUT    /api/v1/bales/{id}               # Update bale
POST   /api/v1/bales/{id}/qr-code       # Generate QR code
GET    /api/v1/bales/by-qr/{code}       # Get bale by QR code
```

#### Containers
```
GET    /api/v1/containers               # List containers
POST   /api/v1/containers               # Create container
GET    /api/v1/containers/{id}          # Get container details
PUT    /api/v1/containers/{id}          # Update container
POST   /api/v1/containers/{id}/add-bales # Add bales to container
POST   /api/v1/containers/{id}/seal     # Seal container
GET    /api/v1/containers/{id}/manifest # Get container manifest
```

#### Shipments
```
GET    /api/v1/shipments                # List shipments
POST   /api/v1/shipments                # Create shipment
GET    /api/v1/shipments/{id}           # Get shipment details
PUT    /api/v1/shipments/{id}           # Update shipment
POST   /api/v1/shipments/{id}/dispatch  # Dispatch shipment
POST   /api/v1/shipments/{id}/track     # Update tracking
GET    /api/v1/shipments/{id}/documents # Get shipment documents
```

### 4. Quality Control

#### Laboratories
```
GET    /api/v1/laboratories             # List laboratories
POST   /api/v1/laboratories             # Create laboratory
GET    /api/v1/laboratories/{id}        # Get lab details
PUT    /api/v1/laboratories/{id}        # Update lab
GET    /api/v1/laboratories/{id}/tests  # Get lab's tests
```

#### Samples
```
GET    /api/v1/samples                  # List samples
POST   /api/v1/samples                  # Create sample
GET    /api/v1/samples/{id}             # Get sample details
PUT    /api/v1/samples/{id}             # Update sample
POST   /api/v1/samples/{id}/test        # Submit for testing
GET    /api/v1/samples/{id}/results     # Get test results
```

#### Test Reports
```
GET    /api/v1/test-reports             # List test reports
POST   /api/v1/test-reports             # Create test report
GET    /api/v1/test-reports/{id}        # Get report details
PUT    /api/v1/test-reports/{id}        # Update report
POST   /api/v1/test-reports/{id}/approve # Approve report
GET    /api/v1/test-reports/{id}/pdf    # Download PDF
```

#### Test Results
```
GET    /api/v1/test-results             # List test results
POST   /api/v1/test-results             # Create test result
GET    /api/v1/test-results/{id}        # Get result details
PUT    /api/v1/test-results/{id}        # Update result
POST   /api/v1/test-results/bulk        # Bulk import results
```

### 5. Customer Management

#### Customers
```
GET    /api/v1/customers                # List customers
POST   /api/v1/customers                # Create customer
GET    /api/v1/customers/{id}           # Get customer details
PUT    /api/v1/customers/{id}           # Update customer
DELETE /api/v1/customers/{id}           # Delete customer
GET    /api/v1/customers/{id}/orders    # Get customer's orders
GET    /api/v1/customers/{id}/documents # Get customer's documents
```

#### Orders
```
GET    /api/v1/orders                   # List orders
POST   /api/v1/orders                   # Create order
GET    /api/v1/orders/{id}              # Get order details
PUT    /api/v1/orders/{id}              # Update order
DELETE /api/v1/orders/{id}              # Cancel order
POST   /api/v1/orders/{id}/confirm      # Confirm order
POST   /api/v1/orders/{id}/ship         # Mark as shipped
GET    /api/v1/orders/{id}/invoice      # Get invoice
```

#### Products
```
GET    /api/v1/products                 # List products
POST   /api/v1/products                 # Create product
GET    /api/v1/products/{id}            # Get product details
PUT    /api/v1/products/{id}            # Update product
DELETE /api/v1/products/{id}            # Delete product
GET    /api/v1/products/{id}/pricing    # Get pricing tiers
```

### 6. Stock Management

#### Stock Levels
```
GET    /api/v1/stock-levels             # Current stock levels
GET    /api/v1/stock-levels/by-location # Stock by location
GET    /api/v1/stock-levels/by-type     # Stock by type
POST   /api/v1/stock-levels/adjust      # Manual adjustment
GET    /api/v1/stock-levels/history     # Stock history
```

#### Stock Movements
```
GET    /api/v1/stock-movements          # List movements
POST   /api/v1/stock-movements          # Create movement
GET    /api/v1/stock-movements/{id}     # Get movement details
POST   /api/v1/stock-movements/transfer # Transfer stock
GET    /api/v1/stock-movements/report   # Movement report
```

### 7. Transport & Logistics

#### Vehicles
```
GET    /api/v1/vehicles                 # List vehicles
POST   /api/v1/vehicles                 # Create vehicle
GET    /api/v1/vehicles/{id}            # Get vehicle details
PUT    /api/v1/vehicles/{id}            # Update vehicle
GET    /api/v1/vehicles/{id}/trips      # Get vehicle trips
```

#### Drivers
```
GET    /api/v1/drivers                  # List drivers
POST   /api/v1/drivers                  # Create driver
GET    /api/v1/drivers/{id}             # Get driver details
PUT    /api/v1/drivers/{id}             # Update driver
GET    /api/v1/drivers/{id}/deliveries  # Get driver deliveries
```

#### Transport Bags
```
GET    /api/v1/transport-bags           # List transport bags
POST   /api/v1/transport-bags           # Create transport bag
GET    /api/v1/transport-bags/{id}      # Get bag details
POST   /api/v1/transport-bags/{id}/scan # Scan QR code
```

### 8. Weather & Environmental

#### Weather Stations
```
GET    /api/v1/weather-stations         # List stations
POST   /api/v1/weather-stations         # Create station
GET    /api/v1/weather-stations/{id}    # Get station details
PUT    /api/v1/weather-stations/{id}    # Update station
GET    /api/v1/weather-stations/{id}/data # Get weather data
```

#### Weather Data
```
GET    /api/v1/weather-data             # List weather data
POST   /api/v1/weather-data             # Record weather data
GET    /api/v1/weather-data/current     # Current conditions
GET    /api/v1/weather-data/forecast    # Weather forecast
GET    /api/v1/weather-data/historical  # Historical data
```

### 9. Reporting & Analytics

#### Reports
```
GET    /api/v1/reports/production       # Production reports
GET    /api/v1/reports/quality          # Quality reports
GET    /api/v1/reports/financial        # Financial reports
GET    /api/v1/reports/inventory        # Inventory reports
POST   /api/v1/reports/custom           # Generate custom report
GET    /api/v1/reports/{id}/download    # Download report
```

#### Analytics
```
GET    /api/v1/analytics/dashboard      # Dashboard metrics
GET    /api/v1/analytics/trends         # Trend analysis
GET    /api/v1/analytics/forecasts      # Production forecasts
GET    /api/v1/analytics/kpis           # Key performance indicators
```

## Portal-Specific Endpoints

### Customer Portal
```
GET    /api/v1/portal/customer/orders          # My orders
GET    /api/v1/portal/customer/shipments       # My shipments
GET    /api/v1/portal/customer/documents       # My documents
GET    /api/v1/portal/customer/certificates    # Quality certificates
POST   /api/v1/portal/customer/support         # Support request
```

### Grower Portal
```
GET    /api/v1/portal/grower/deliveries        # My deliveries
GET    /api/v1/portal/grower/test-results      # My test results
GET    /api/v1/portal/grower/payments          # My payments
GET    /api/v1/portal/grower/fields            # My fields
POST   /api/v1/portal/grower/harvest-request   # Request harvest
```

### Shareholder Portal
```
GET    /api/v1/portal/shareholder/certificates # Share certificates
GET    /api/v1/portal/shareholder/dividends    # Dividend history
GET    /api/v1/portal/shareholder/reports      # Company reports
GET    /api/v1/portal/shareholder/meetings     # Meeting information
```

## Request/Response Formats

### Standard Response Structure
```json
{
    "success": true,
    "data": {
        // Resource data
    },
    "meta": {
        "timestamp": "2024-01-15T10:30:00Z",
        "version": "1.0",
        "request_id": "uuid"
    }
}
```

### Paginated Response
```json
{
    "success": true,
    "data": [...],
    "links": {
        "first": "url",
        "last": "url",
        "prev": "url",
        "next": "url"
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 10,
        "per_page": 20,
        "to": 20,
        "total": 200
    }
}
```

### Error Response
```json
{
    "success": false,
    "error": {
        "code": "VALIDATION_ERROR",
        "message": "The given data was invalid.",
        "details": {
            "field_name": ["Error message"]
        }
    },
    "meta": {
        "timestamp": "2024-01-15T10:30:00Z",
        "request_id": "uuid"
    }
}
```

## Query Parameters

### Filtering
```
GET /api/v1/harvests?field_id=5&status=completed&date_from=2024-01-01
```

### Sorting
```
GET /api/v1/harvests?sort=-harvest_date,wet_weight
```
- Prefix with `-` for descending order

### Including Relations
```
GET /api/v1/harvests?include=field,batches,drying_batches
```

### Pagination
```
GET /api/v1/harvests?page=2&per_page=50
```

### Search
```
GET /api/v1/customers?search=john&search_fields=name,email
```

## Webhook Events

### Available Webhooks
```
harvest.created
harvest.completed
batch.dried
bale.created
container.sealed
shipment.dispatched
test.completed
order.placed
order.shipped
stock.low_alert
```

### Webhook Payload
```json
{
    "event": "harvest.created",
    "data": {
        // Event specific data
    },
    "occurred_at": "2024-01-15T10:30:00Z",
    "signature": "hmac_signature"
}
```

## Rate Limiting

### Default Limits
- Anonymous: 60 requests/minute
- Authenticated: 600 requests/minute
- Admin: 1200 requests/minute

### Headers
```
X-RateLimit-Limit: 600
X-RateLimit-Remaining: 599
X-RateLimit-Reset: 1642248000
```

## API Versioning

### Version Strategy
- URL versioning: `/api/v1/`, `/api/v2/`
- Breaking changes require new version
- Deprecation notice: 6 months
- Sunset period: 12 months

### Version Header
```
X-API-Version: 1.0
X-API-Deprecated: false
X-API-Sunset-Date: 2025-01-15
```

## Security

### Authentication Methods
1. Bearer Token (JWT)
2. API Key (for external integrations)
3. OAuth 2.0 (for partner integrations)

### Required Headers
```
Authorization: Bearer {token}
Accept: application/json
Content-Type: application/json
X-Requested-With: XMLHttpRequest
```

### CORS Configuration
```
Access-Control-Allow-Origin: https://app.steviasphere.com
Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS
Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With
```

## GraphQL Alternative

### Endpoint
```
POST /graphql
```

### Example Query
```graphql
query GetHarvestWithBatches($id: ID!) {
    harvest(id: $id) {
        id
        harvest_date
        wet_weight
        field {
            name
            farm {
                name
            }
        }
        batches {
            id
            status
            drying_batches {
                id
                status
            }
        }
    }
}
```

## Testing Endpoints

### Health Check
```
GET /api/health
Response: {"status": "healthy", "timestamp": "..."}
```

### API Status
```
GET /api/status
Response: {"version": "1.0", "environment": "production"}
```

## SDK Support

Planned SDKs:
- PHP SDK
- JavaScript/TypeScript SDK
- Python SDK
- Mobile SDKs (iOS/Android)

## API Documentation

- Interactive docs: `/api/documentation`
- OpenAPI spec: `/api/openapi.json`
- Postman collection: `/api/postman.json`