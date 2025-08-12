# Model Relationships Diagram

Generated on: $(date)

## Entity Relationship Overview

```mermaid
erDiagram
    Organisation ||--o{ Farm : owns
    Organisation ||--o{ User : employs
    Organisation ||--o{ Customer : has
    
    Farm ||--o{ Field : contains
    Field ||--o{ HarvestBatch : produces
    Field }o--|| WeatherStation : monitors
    
    HarvestBatch ||--o{ DryingBatch : enters
    DryingBatch ||--o{ DriedBag : produces
    DriedBag ||--o{ DeleafingBatch : enters
    DeleafingBatch ||--o{ Bale : produces
    
    Bale }o--o{ Container : loaded_into
    Container }o--|| TransportShipment : shipped_in
    Container }o--o{ Customer : allocated_to
    
    Customer ||--o{ Order : places
    Order ||--o{ OrderItem : contains
    OrderItem }o--|| Product : references
    
    Laboratory ||--o{ TestReport : generates
    TestReport ||--o{ TestResult : contains
    Sample }o--|| TestReport : tested_in
    
    User }o--o| Driver : can_be
    Driver ||--o{ TransportShipment : drives
    Vehicle ||--o{ TransportShipment : transports
```

## Domain-Specific Relationships

### Farming Domain
```mermaid
graph TD
    Farm[Farm] --> Field[Field]
    Field --> HarvestBatch[HarvestBatch]
    HarvestBatch --> Status{Status}
    Status --> |Harvested| Transit[In Transit]
    Transit --> |Delivered| Processing[Processing]
    Processing --> |Complete| DryingBatch[DryingBatch]
```

### Processing Domain
```mermaid
graph TD
    HarvestBatch[HarvestBatch] --> DryingBatch[DryingBatch]
    DryingBatch --> DriedBag[DriedBag]
    DriedBag --> DeleafingBatch[DeleafingBatch]
    DeleafingBatch --> Bale[Bale]
    Bale --> QRCode[QR Code Generated]
```

### Quality Control Flow
```mermaid
graph TD
    Sample[Sample] --> Laboratory[Laboratory]
    Laboratory --> Testing[Testing Process]
    Testing --> TestReport[TestReport]
    TestReport --> TestResult[TestResults]
    TestResult --> Certificate[Quality Certificate]
```

### Stock Movement Flow
```mermaid
graph TD
    HarvestBatch[HarvestBatch] --> StockAddition[Stock Addition]
    StockAddition --> StockLevel[StockLevel]
    Processing[Processing] --> StockDeduction[Stock Deduction]
    StockDeduction --> StockLevel
    StockLevel --> StockMovement[StockMovement Log]
```

## Detailed Model Relationships

### Extracted Relationships from Code

## Relationship Statistics

- Total Models:       40
- BelongsTo relationships:       61
- HasMany relationships:       42
- HasOne relationships:        3
- BelongsToMany relationships:        8

## Key Observations for Rebuild

1. **Central Entities**: Organisation, Farm, Field are core to the system
2. **Processing Chain**: HarvestBatch → DryingBatch → DriedBag → DeleafingBatch → Bale
3. **Quality Control**: Sample → TestReport → TestResult chain for quality assurance
4. **Stock Management**: StockLevel and StockMovement track inventory
5. **Multi-tenancy**: Organisation model suggests multi-tenant architecture
