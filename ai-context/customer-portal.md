# Customer Portal - AI Context

## Overview
The customer portal provides B2B customers with self-service access to their orders, shipments, quality certificates, and documents.

## Portal Access Scope

### Accessible Entities
Customers should ONLY see:
- Their own orders and order history
- Shipments related to their orders
- Quality certificates for their shipments
- Documents specifically shared with them
- Their company profile and contacts
- Product catalog and pricing (their tier only)

### Restricted Access
Customers should NEVER see:
- Other customers' data
- Internal processing details
- Cost/margin information
- Farm/field specific data
- Employee information
- System settings

## Key Features

### 1. Dashboard
```php
// Reference: ../steviasphere-legacy/resources/js/pages/Customer/Dashboard.vue
```
- Order summary widget
- Recent shipments tracker
- Pending documents
- Quality certificates awaiting download
- Account balance (if credit customer)

### 2. Order Management
```php
// Reference: ../steviasphere-legacy/app/Http/Controllers/OrderController.php
// Implement as: app/Http/Controllers/Customer/OrderController.php
```

**Features:**
- View order history with filtering
- Track order status
- Download order documents
- Request order modifications (before processing)
- View order details and line items
- Export order data

**Business Rules:**
- Cannot modify confirmed orders
- Can only cancel if status is 'draft' or 'confirmed'
- Minimum order quantities apply

### 3. Shipment Tracking
```php
// Reference: ../steviasphere-legacy/app/Models/TransportShipment.php
// Reference: ../steviasphere-legacy/app/Models/Container.php
```

**Features:**
- Real-time shipment tracking
- Container details and seal numbers
- Estimated delivery dates
- Shipping documents download
- Delivery confirmation

**UI Components:**
- Shipment timeline view
- Map view for tracking (if GPS enabled)
- Document checklist

### 4. Quality Certificates
```php
// Reference: ../steviasphere-legacy/app/Models/TestReport.php
// Reference: ../steviasphere-legacy/app/Models/PreShipmentSample.php
```

**Features:**
- View test results for shipments
- Download certificates in PDF
- Certificate authenticity verification via QR
- Historical certificate archive
- Request retesting (if within timeframe)

### 5. Document Center
```php
// Reference: ../steviasphere-legacy/app/Models/CustomerDocument.php
```

**Document Types:**
- Invoices
- Packing lists
- Certificates of analysis
- Phytosanitary certificates
- Certificates of origin
- Contracts
- Product specifications

**Features:**
- Document search and filtering
- Bulk download
- Document expiry notifications
- Digital signature verification

### 6. Product Catalog
```php
// Reference: ../steviasphere-legacy/app/Models/Product.php
```

**Features:**
- Browse available products
- View specifications
- Check stock availability
- See customer-specific pricing
- Request samples
- Download product data sheets

### 7. Support & Communication
**Features:**
- Support ticket system
- Order-related inquiries
- Document requests
- Direct messaging with account manager
- FAQ section

## Authentication & Authorization

### Login Flow
```php
// Customer-specific authentication
Route::post('/api/v1/portal/customer/login', [CustomerAuthController::class, 'login']);
```

### Permissions
```php
// Customer role permissions
$customer->givePermissionTo([
    'view-own-orders',
    'create-orders',
    'view-own-shipments',
    'download-own-documents',
    'view-product-catalog',
    'view-own-certificates',
    'create-support-tickets'
]);
```

### Data Scoping
```php
// Always scope queries to customer
class CustomerOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('customer_id', auth()->user()->customer_id)
            ->with(['items', 'shipments'])
            ->paginate();
    }
}
```

## UI/UX Considerations

### Design Principles
- Clean, professional B2B interface
- Mobile-responsive for on-the-go access
- Fast loading times (< 2 seconds)
- Intuitive navigation
- Clear CTAs for primary actions

### Component Structure
```vue
<!-- Use shared components from legacy -->
resources/js/components/ui/         <!-- Reuse these -->
resources/js/components/tables/     <!-- Adapt for customer context -->

<!-- New customer-specific components -->
customer/components/OrderSummary.vue
customer/components/ShipmentTracker.vue
customer/components/CertificateViewer.vue
```

### State Management
```javascript
// Customer-specific stores
useCustomerAuth()     // Authentication state
useCustomerOrders()   // Order management
useCustomerDocs()     // Document management
```

## API Endpoints

### Customer-Specific Routes
```php
Route::prefix('api/v1/portal/customer')->middleware(['auth:customer'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [CustomerDashboardController::class, 'index']);
    
    // Orders
    Route::get('/orders', [CustomerOrderController::class, 'index']);
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show']);
    Route::post('/orders', [CustomerOrderController::class, 'store']);
    Route::put('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel']);
    
    // Shipments
    Route::get('/shipments', [CustomerShipmentController::class, 'index']);
    Route::get('/shipments/{shipment}', [CustomerShipmentController::class, 'show']);
    Route::get('/shipments/{shipment}/track', [CustomerShipmentController::class, 'track']);
    
    // Documents
    Route::get('/documents', [CustomerDocumentController::class, 'index']);
    Route::get('/documents/{document}/download', [CustomerDocumentController::class, 'download']);
    
    // Certificates
    Route::get('/certificates', [CustomerCertificateController::class, 'index']);
    Route::get('/certificates/{certificate}', [CustomerCertificateController::class, 'show']);
    
    // Support
    Route::post('/support/tickets', [CustomerSupportController::class, 'create']);
});
```

## Security Considerations

### Data Protection
- Implement row-level security
- Use UUIDs for public-facing IDs
- Encrypt sensitive documents at rest
- Log all document access
- Implement rate limiting

### Session Management
- Shorter session timeout (30 minutes)
- Remember me option
- Two-factor authentication for high-value customers
- IP whitelisting option

## Integration Points

### Email Notifications
- Order confirmation
- Shipment updates
- Document availability
- Certificate ready
- Payment reminders

### Webhooks (Optional)
```php
// Allow customers to configure webhooks
WebhookEndpoint::create([
    'customer_id' => $customerId,
    'url' => 'https://customer.com/webhook',
    'events' => ['order.shipped', 'certificate.ready']
]);
```

## Performance Requirements

- Page load: < 2 seconds
- API response: < 500ms
- Document download: Optimized for large files
- Search results: < 1 second
- Real-time updates via WebSockets

## Testing Scenarios

1. **Authentication**: Login, logout, session timeout
2. **Order Flow**: Create, view, cancel orders
3. **Document Access**: View, download, search documents
4. **Shipment Tracking**: Real-time updates
5. **Data Isolation**: Verify customer can't access other customers' data
6. **Performance**: Load testing with multiple concurrent users

## Reference Implementation

When building, reference:
- Legacy customer pages: `../steviasphere-legacy/resources/js/pages/Customer/`
- Legacy customer controller: `../steviasphere-legacy/app/Http/Controllers/CustomerController.php`
- Admin customer management: `../steviasphere-legacy/app/Http/Controllers/Admin/CustomerController.php`

But implement with:
- Proper data scoping
- Customer-specific authorization
- Enhanced UX for self-service
- API-first approach