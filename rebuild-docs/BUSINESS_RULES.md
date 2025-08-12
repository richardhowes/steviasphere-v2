# SteviaSphere Business Rules & Domain Logic

## Core Business Concepts

### Supply Chain Flow
```
Fields → Harvest → Harvest Batches → Drying → Dried Bags → Deleafing → Bales → Containers → Shipment → Customer
```

### Traceability Principle
Every product unit must be traceable back to its source field and harvest date through QR codes and batch numbers.

## 1. Farming Domain Rules

### Field Management
- **Field Code Format**: `FARM_CODE-FIELD_NUMBER` (e.g., "WOS-001")
- **Field Status**: Active, Dormant, Under Preparation, Retired
- **Minimum Field Size**: 0.5 hectares
- **Maximum Field Size**: No limit, but typically < 50 hectares
- **Field Boundaries**: Must be defined as GeoJSON polygon
- **Row Numbering**: Sequential from 1, resets per field

### Harvest Rules
- **Harvest Window**: Can only harvest mature plants (>90 days from planting)
- **Wet Weight Recording**: Must be recorded within 4 hours of harvest
- **Harvest Status Flow**: 
  ```
  Scheduled → In Progress → Completed → Delivered
  ```
- **Multiple Batches**: One harvest can produce multiple batches
- **Weight Loss**: Expected 80-85% weight reduction from wet to dry

### Harvest Batch Rules
- **Batch Size**: Minimum 50kg wet weight, maximum 1000kg
- **Row Range**: Must be contiguous (e.g., rows 10-15, not 10,12,15)
- **Delivery Window**: Must be delivered to drying within 24 hours
- **Batch Code**: `HB-YYYY-MM-DD-XXXX` where XXXX is sequential
- **Status Progression**:
  ```
  Harvested → In Transit → Delivered → Processing → Processed
  ```

## 2. Processing Domain Rules

### Drying Process
- **Drying Duration**: 48-72 hours standard
- **Temperature Range**: 35-45°C
- **Humidity Target**: < 12% final moisture content
- **Weight Reduction**: 80-85% (wet to dry ratio)
- **Batch Mixing**: Can combine multiple harvest batches in one dryer
- **Dryer Capacity**: Must not exceed rated capacity
- **Quality Check**: Moisture content must be tested before bagging

### Dried Bags
- **Standard Weight**: 25kg or 50kg bags only
- **Bag Numbering**: Sequential per drying batch
- **QR Code**: Unique per bag, contains full traceability
- **Storage Duration**: Maximum 6 months before processing
- **Storage Conditions**: Temperature < 25°C, Humidity < 60%

### Deleafing Process
- **Input**: Dried bags only (not wet material)
- **Output Ratio**: 1kg dried leaves → 0.6-0.7kg deleafed product
- **Batch Size**: Minimum 100kg, maximum 500kg per batch
- **Processing Stages**:
  ```
  Preparation → Feeding → Deleafing → Sieving → Baling → Complete
  ```
- **Quality Control**: Visual inspection required before baling

### Bale Creation
- **Standard Weight**: 100kg, 150kg, or 200kg
- **Compression Ratio**: 3:1 (loose to compressed)
- **Bale Code**: `BALE-YYYY-MM-DD-XXXX`
- **Wrapping**: Food-grade plastic, double-wrapped
- **QR Code**: Must link to source deleafing batch
- **Maximum Storage**: 12 months in controlled conditions

## 3. Factory & Logistics Rules

### Container Loading
- **Container Types**: 20ft (10-12 tons) or 40ft (20-24 tons)
- **Loading Rules**:
  - Must not exceed weight limit
  - Must not exceed volume limit
  - FIFO principle for bale selection
  - Same quality grade per container preferred
- **Documentation**: Packing list, certificate of analysis required
- **Sealing**: Once sealed, cannot be reopened without authorization

### Shipment Rules
- **Pre-shipment Sample**: Required for every container
- **Documentation Required**:
  - Commercial invoice
  - Packing list
  - Certificate of origin
  - Phytosanitary certificate
  - Quality certificate
- **Tracking**: GPS tracking required for high-value shipments
- **Insurance**: Mandatory for shipments > $10,000

### Transport Management
- **Vehicle Types**: Small truck (<5 tons), Large truck (>5 tons)
- **Driver Assignment**: Must have valid license and training
- **Load Verification**: Weight must be verified at origin and destination
- **Delivery Window**: Must deliver within agreed timeframe
- **Temperature Control**: Required for finished products

## 4. Quality Control Rules

### Sampling Requirements
- **Harvest Samples**: 1 sample per 500kg wet weight
- **Dried Product Samples**: 1 sample per drying batch
- **Bale Samples**: 1 composite sample per 10 bales
- **Container Samples**: Composite from all bales in container
- **Sample Size**: Minimum 100g for lab testing
- **Retention Period**: 12 months after shipment

### Testing Parameters
- **Moisture Content**: Must be < 12%
- **Stevioside Content**: Minimum 5% (product dependent)
- **Rebaudioside A**: Minimum 3% (product dependent)
- **Microbiological**: 
  - Total plate count < 10,000 CFU/g
  - Yeast & mold < 100 CFU/g
  - E. coli: Negative
  - Salmonella: Negative
- **Heavy Metals**: Within WHO/FAO limits
- **Pesticide Residues**: Below MRL (Maximum Residue Limits)

### Quality Grades
1. **Premium Grade**: RA > 60%, Total steviol > 95%
2. **Standard Grade**: RA > 40%, Total steviol > 90%
3. **Industrial Grade**: RA > 20%, Total steviol > 80%
4. **Reject**: Below industrial grade specifications

### Certificate Requirements
- **Test Report Validity**: 6 months from test date
- **Approval Chain**: Lab Tech → Lab Manager → QA Manager
- **Retest Triggers**:
  - Failed initial test
  - Customer complaint
  - Storage beyond 6 months
  - Visible deterioration

## 5. Stock Management Rules

### Stock Types
- **Wet Leaves**: At field (0-24 hours)
- **Dried Leaves**: At warehouse (bags)
- **Deleafed Product**: At factory (bales)
- **Finished Product**: At factory (containers)

### Stock Movements
- **Movement Types**: 
  - Harvest Addition
  - Processing Deduction
  - Transfer Between Locations
  - Sales Deduction
  - Adjustment (with justification)
- **Approval Required**: For adjustments > 100kg
- **Audit Trail**: All movements must be logged with user and timestamp

### Inventory Rules
- **Cycle Count**: Monthly for high-value items
- **Full Count**: Annually for all items
- **Variance Tolerance**: ±2% for bulk items
- **FIFO Enforcement**: Older stock must be used first
- **Minimum Stock Levels**: Set per product type
- **Reorder Points**: Automatic alerts when below minimum

## 6. Customer & Order Management

### Customer Categories
1. **Direct Export**: Minimum order 1 container
2. **Local Wholesale**: Minimum order 1 ton
3. **Retail**: Minimum order 100kg
4. **Sample**: Maximum 5kg for evaluation

### Pricing Rules
- **Base Price**: Set per product grade
- **Volume Discounts**:
  - 5-10 tons: 5% discount
  - 10-20 tons: 10% discount
  - >20 tons: 15% discount
- **Payment Terms**:
  - Prepayment: 2% discount
  - Net 30: Standard
  - Net 60: 2% premium
- **Currency**: USD for export, local for domestic

### Order Processing
- **Order Status Flow**:
  ```
  Draft → Confirmed → Processing → Ready → Shipped → Delivered → Completed
  ```
- **Confirmation Requirements**:
  - Stock availability check
  - Credit check for credit customers
  - Quality specifications agreement
- **Lead Time**: 
  - Stock items: 5-7 days
  - Custom processing: 15-30 days
- **Cancellation**: Allowed until processing starts

## 7. Compliance & Regulatory

### Traceability Requirements
- **Batch Records**: Maintain for 5 years
- **Chain of Custody**: Document every transfer
- **Recall Capability**: Trace any batch within 4 hours
- **Customer Complaints**: Response within 48 hours

### Organic Certification Rules
- **Separate Processing**: No mixing with conventional
- **Equipment Cleaning**: Document between batches
- **Storage Segregation**: Physical separation required
- **Record Keeping**: Detailed logs of all operations

### Export Compliance
- **Documentation**: Complete set required before shipping
- **Inspections**: Pre-shipment inspection may be required
- **Certifications**: Country-specific requirements
- **Labeling**: Must comply with destination country rules

## 8. Environmental & Sustainability

### Weather Monitoring
- **Parameters**: Temperature, humidity, rainfall, wind
- **Recording Frequency**: Hourly automated, daily manual
- **Alert Thresholds**:
  - High temperature: > 40°C
  - Low temperature: < 10°C
  - Heavy rainfall: > 50mm/day
  - High wind: > 60 km/h

### Sustainability Metrics
- **Water Usage**: Track per kg produced
- **Energy Consumption**: Monitor per processing stage
- **Waste Generation**: Measure and minimize
- **Carbon Footprint**: Calculate annually

## 9. Financial Rules

### Grower Payments
- **Payment Basis**: Dry weight delivered
- **Quality Premiums**: 
  - Premium grade: +20%
  - Standard grade: Base price
  - Below standard: -20%
- **Payment Terms**: Within 30 days of delivery
- **Deductions**: 
  - Moisture > 12%: Proportional deduction
  - Foreign matter > 2%: 5% deduction

### Shareholder Rules
- **Share Classes**: Common, Preferred
- **Dividend Policy**: Annual, based on profits
- **Voting Rights**: 1 share = 1 vote
- **Transfer Restrictions**: Board approval required
- **Information Rights**: Quarterly reports, annual meetings

## 10. System & Operational Rules

### User Roles & Permissions
- **Super Admin**: Full system access
- **Organization Admin**: Organization-wide access
- **Farm Manager**: Farm operations access
- **Lab Manager**: Quality control access
- **Warehouse Manager**: Inventory access
- **Customer Service**: Order and customer access
- **Grower**: Own deliveries and payments
- **Customer**: Own orders and documents

### Data Validation Rules
- **Dates**: Cannot be future dates for completed actions
- **Weights**: Must be positive numbers
- **Percentages**: Must be between 0-100
- **Status Changes**: Must follow defined progression
- **Deletions**: Soft delete with audit trail

### Notification Triggers
- **Low Stock**: When below reorder point
- **Quality Failure**: Immediate to QA manager
- **Order Confirmation**: To customer and sales
- **Payment Received**: To finance and customer
- **Shipment Dispatch**: To customer with tracking

### Audit & Logging
- **User Actions**: Log all create, update, delete
- **Status Changes**: Track with timestamp and user
- **Login Attempts**: Record successful and failed
- **API Calls**: Log with rate limiting
- **Report Generation**: Track usage and parameters

## Business Logic Priority

When implementing, prioritize:
1. **Safety**: Ensure data integrity and security
2. **Compliance**: Meet regulatory requirements
3. **Quality**: Maintain product standards
4. **Efficiency**: Optimize operations
5. **User Experience**: Make system intuitive

## Exception Handling

### Common Exceptions
- **Insufficient Stock**: Prevent overselling
- **Quality Failure**: Quarantine affected batches
- **Payment Failure**: Hold order processing
- **System Errors**: Graceful degradation with notifications

### Escalation Matrix
- **Level 1**: Operational staff handles
- **Level 2**: Supervisor approval required
- **Level 3**: Manager intervention needed
- **Level 4**: Executive decision required

Remember: These rules form the core of the business logic. Any deviation requires explicit approval and documentation.