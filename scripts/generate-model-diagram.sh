#!/bin/bash

# SteviaSphere Model Relationship Diagram Generator
# Creates a visual representation of model relationships

LEGACY_DIR="."
OUTPUT_DIR="./rebuild-docs"
OUTPUT_FILE="$OUTPUT_DIR/MODEL_RELATIONSHIPS.md"

# Check if legacy directory exists
if [ ! -d "$LEGACY_DIR" ]; then
    echo "Error: Legacy directory not found at $LEGACY_DIR"
    echo "Please ensure you've renamed the current directory to 'steviasphere-legacy'"
    exit 1
fi

echo "Generating model relationship diagram..."
echo "Output will be saved to: $OUTPUT_FILE"

# Start creating the model relationships document
cat > "$OUTPUT_FILE" << 'EOF'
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

EOF

# Extract actual relationships from models
echo "### Extracted Relationships from Code" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

if [ -d "$LEGACY_DIR/app/Models" ]; then
    for model in "$LEGACY_DIR"/app/Models/*.php; do
        if [ -f "$model" ]; then
            model_name=$(basename "$model" .php)
            
            # Check if file has relationships
            if grep -q "function.*\(belongsTo\|hasMany\|hasOne\|belongsToMany\|morphTo\|morphMany\)" "$model"; then
                echo "#### $model_name" >> "$OUTPUT_FILE"
                echo '```php' >> "$OUTPUT_FILE"
                
                # Extract belongsTo relationships
                grep -E "public function.*belongsTo" "$model" | while read -r line; do
                    func_name=$(echo "$line" | sed -n 's/.*function \([^(]*\).*/\1/p')
                    if grep -A 5 "$line" "$model" | grep -q "::class"; then
                        related_model=$(grep -A 5 "$line" "$model" | grep "::class" | sed -n "s/.*\([A-Z][a-zA-Z]*\)::class.*/\1/p" | head -1)
                        echo "- belongsTo: $func_name() -> $related_model" >> "$OUTPUT_FILE"
                    fi
                done
                
                # Extract hasMany relationships
                grep -E "public function.*hasMany" "$model" | while read -r line; do
                    func_name=$(echo "$line" | sed -n 's/.*function \([^(]*\).*/\1/p')
                    if grep -A 5 "$line" "$model" | grep -q "::class"; then
                        related_model=$(grep -A 5 "$line" "$model" | grep "::class" | sed -n "s/.*\([A-Z][a-zA-Z]*\)::class.*/\1/p" | head -1)
                        echo "- hasMany: $func_name() -> $related_model" >> "$OUTPUT_FILE"
                    fi
                done
                
                # Extract hasOne relationships
                grep -E "public function.*hasOne" "$model" | while read -r line; do
                    func_name=$(echo "$line" | sed -n 's/.*function \([^(]*\).*/\1/p')
                    if grep -A 5 "$line" "$model" | grep -q "::class"; then
                        related_model=$(grep -A 5 "$line" "$model" | grep "::class" | sed -n "s/.*\([A-Z][a-zA-Z]*\)::class.*/\1/p" | head -1)
                        echo "- hasOne: $func_name() -> $related_model" >> "$OUTPUT_FILE"
                    fi
                done
                
                # Extract belongsToMany relationships
                grep -E "public function.*belongsToMany" "$model" | while read -r line; do
                    func_name=$(echo "$line" | sed -n 's/.*function \([^(]*\).*/\1/p')
                    if grep -A 5 "$line" "$model" | grep -q "::class"; then
                        related_model=$(grep -A 5 "$line" "$model" | grep "::class" | sed -n "s/.*\([A-Z][a-zA-Z]*\)::class.*/\1/p" | head -1)
                        echo "- belongsToMany: $func_name() -> $related_model" >> "$OUTPUT_FILE"
                    fi
                done
                
                echo '```' >> "$OUTPUT_FILE"
                echo "" >> "$OUTPUT_FILE"
            fi
        fi
    done
fi

# Add relationship statistics
echo "## Relationship Statistics" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

if [ -d "$LEGACY_DIR/app/Models" ]; then
    total_models=$(find "$LEGACY_DIR/app/Models" -name "*.php" | wc -l)
    total_belongsTo=$(grep -r "belongsTo" "$LEGACY_DIR/app/Models" | wc -l)
    total_hasMany=$(grep -r "hasMany" "$LEGACY_DIR/app/Models" | wc -l)
    total_hasOne=$(grep -r "hasOne" "$LEGACY_DIR/app/Models" | wc -l)
    total_belongsToMany=$(grep -r "belongsToMany" "$LEGACY_DIR/app/Models" | wc -l)
    
    echo "- Total Models: $total_models" >> "$OUTPUT_FILE"
    echo "- BelongsTo relationships: $total_belongsTo" >> "$OUTPUT_FILE"
    echo "- HasMany relationships: $total_hasMany" >> "$OUTPUT_FILE"
    echo "- HasOne relationships: $total_hasOne" >> "$OUTPUT_FILE"
    echo "- BelongsToMany relationships: $total_belongsToMany" >> "$OUTPUT_FILE"
fi

echo "" >> "$OUTPUT_FILE"
echo "## Key Observations for Rebuild" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
echo "1. **Central Entities**: Organisation, Farm, Field are core to the system" >> "$OUTPUT_FILE"
echo "2. **Processing Chain**: HarvestBatch → DryingBatch → DriedBag → DeleafingBatch → Bale" >> "$OUTPUT_FILE"
echo "3. **Quality Control**: Sample → TestReport → TestResult chain for quality assurance" >> "$OUTPUT_FILE"
echo "4. **Stock Management**: StockLevel and StockMovement track inventory" >> "$OUTPUT_FILE"
echo "5. **Multi-tenancy**: Organisation model suggests multi-tenant architecture" >> "$OUTPUT_FILE"

echo ""
echo "Model relationship diagram generated!"
echo "Results saved to: $OUTPUT_FILE"
echo ""
echo "Note: The Mermaid diagrams can be viewed in any Markdown viewer that supports Mermaid"
echo "      (GitHub, GitLab, VS Code with Mermaid extension, etc.)"