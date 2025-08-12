#!/bin/bash

# SteviaSphere Feature Extraction Script
# This script extracts key information from the legacy codebase for reference during rebuild

LEGACY_DIR="."
OUTPUT_DIR="./rebuild-docs"
OUTPUT_FILE="$OUTPUT_DIR/FEATURES_INVENTORY.md"

# Check if legacy directory exists
if [ ! -d "$LEGACY_DIR" ]; then
    echo "Error: Legacy directory not found at $LEGACY_DIR"
    echo "Please ensure you've renamed the current directory to 'steviasphere-legacy'"
    exit 1
fi

echo "Extracting features from legacy codebase..."
echo "Output will be saved to: $OUTPUT_FILE"

# Start creating the feature inventory
cat > "$OUTPUT_FILE" << 'EOF'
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

EOF

# Extract Routes
echo "## Routes and Controllers" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
echo "### Web Routes" >> "$OUTPUT_FILE"
echo '```php' >> "$OUTPUT_FILE"
if [ -f "$LEGACY_DIR/routes/web.php" ]; then
    grep -E "Route::(get|post|put|delete|patch|resource)" "$LEGACY_DIR/routes/web.php" | sed 's/^//' >> "$OUTPUT_FILE"
fi
echo '```' >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

# Extract API Routes if they exist
if [ -f "$LEGACY_DIR/routes/api.php" ]; then
    echo "### API Routes" >> "$OUTPUT_FILE"
    echo '```php' >> "$OUTPUT_FILE"
    grep -E "Route::(get|post|put|delete|patch|resource|apiResource)" "$LEGACY_DIR/routes/api.php" >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
fi

# Extract Models and Relationships
echo "## Models and Relationships" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

if [ -d "$LEGACY_DIR/app/Models" ]; then
    for model in "$LEGACY_DIR"/app/Models/*.php; do
        if [ -f "$model" ]; then
            model_name=$(basename "$model" .php)
            echo "### $model_name" >> "$OUTPUT_FILE"
            echo '```php' >> "$OUTPUT_FILE"
            
            # Extract fillable fields
            echo "// Fillable fields" >> "$OUTPUT_FILE"
            grep -A 10 "protected \$fillable" "$model" | head -15 >> "$OUTPUT_FILE"
            
            echo "" >> "$OUTPUT_FILE"
            echo "// Relationships" >> "$OUTPUT_FILE"
            grep -E "public function .*(belongsTo|hasMany|hasOne|belongsToMany|morphTo|morphMany)" "$model" >> "$OUTPUT_FILE"
            
            echo '```' >> "$OUTPUT_FILE"
            echo "" >> "$OUTPUT_FILE"
        fi
    done
fi

# Extract Database Structure
echo "## Database Structure" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
echo "### Migrations (in order)" >> "$OUTPUT_FILE"
echo '```' >> "$OUTPUT_FILE"
if [ -d "$LEGACY_DIR/database/migrations" ]; then
    ls -1 "$LEGACY_DIR"/database/migrations/*.php | xargs -n1 basename | sort >> "$OUTPUT_FILE"
fi
echo '```' >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

# Extract Services
echo "## Services and Business Logic" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
if [ -d "$LEGACY_DIR/app/Services" ]; then
    echo "### Available Services" >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    find "$LEGACY_DIR/app/Services" -name "*.php" -type f | xargs -n1 basename | sort >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
    
    # Extract public methods from services
    for service in "$LEGACY_DIR"/app/Services/*.php; do
        if [ -f "$service" ]; then
            service_name=$(basename "$service" .php)
            echo "### $service_name Methods" >> "$OUTPUT_FILE"
            echo '```php' >> "$OUTPUT_FILE"
            grep "public function" "$service" | sed 's/{$//' >> "$OUTPUT_FILE"
            echo '```' >> "$OUTPUT_FILE"
            echo "" >> "$OUTPUT_FILE"
        fi
    done
fi

# Extract Vue Components
echo "## Vue Components" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
echo "### Page Components" >> "$OUTPUT_FILE"
echo '```' >> "$OUTPUT_FILE"
if [ -d "$LEGACY_DIR/resources/js/pages" ]; then
    find "$LEGACY_DIR/resources/js/pages" -name "*.vue" -type f | sed "s|$LEGACY_DIR/resources/js/pages/||" | sort >> "$OUTPUT_FILE"
fi
echo '```' >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

echo "### Shared Components" >> "$OUTPUT_FILE"
echo '```' >> "$OUTPUT_FILE"
if [ -d "$LEGACY_DIR/resources/js/components" ]; then
    find "$LEGACY_DIR/resources/js/components" -name "*.vue" -o -name "*.tsx" -type f | sed "s|$LEGACY_DIR/resources/js/components/||" | sort >> "$OUTPUT_FILE"
fi
echo '```' >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

# Extract Controllers and their methods
echo "## Controller Methods" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
if [ -d "$LEGACY_DIR/app/Http/Controllers" ]; then
    for controller in "$LEGACY_DIR"/app/Http/Controllers/*.php; do
        if [ -f "$controller" ]; then
            controller_name=$(basename "$controller" .php)
            echo "### $controller_name" >> "$OUTPUT_FILE"
            echo '```php' >> "$OUTPUT_FILE"
            grep "public function" "$controller" | sed 's/{$//' | sed 's/^[[:space:]]*//' >> "$OUTPUT_FILE"
            echo '```' >> "$OUTPUT_FILE"
            echo "" >> "$OUTPUT_FILE"
        fi
    done
fi

# Extract Validation Rules from Form Requests
echo "## Validation Rules" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
if [ -d "$LEGACY_DIR/app/Http/Requests" ]; then
    echo "### Form Request Classes" >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    find "$LEGACY_DIR/app/Http/Requests" -name "*.php" -type f | xargs -n1 basename | sort >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
fi
echo "" >> "$OUTPUT_FILE"

# Extract Events and Listeners
echo "## Events and Listeners" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

if [ -d "$LEGACY_DIR/app/Events" ]; then
    echo "### Events" >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    find "$LEGACY_DIR/app/Events" -name "*.php" -type f | xargs -n1 basename | sort >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
fi

if [ -d "$LEGACY_DIR/app/Listeners" ]; then
    echo "### Listeners" >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    find "$LEGACY_DIR/app/Listeners" -name "*.php" -type f | xargs -n1 basename | sort >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
fi

# Add summary statistics
echo "## Summary Statistics" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
echo "- Total Models: $(find "$LEGACY_DIR/app/Models" -name "*.php" 2>/dev/null | wc -l)" >> "$OUTPUT_FILE"
echo "- Total Controllers: $(find "$LEGACY_DIR/app/Http/Controllers" -name "*.php" 2>/dev/null | wc -l)" >> "$OUTPUT_FILE"
echo "- Total Migrations: $(find "$LEGACY_DIR/database/migrations" -name "*.php" 2>/dev/null | wc -l)" >> "$OUTPUT_FILE"
echo "- Total Vue Components: $(find "$LEGACY_DIR/resources/js" -name "*.vue" 2>/dev/null | wc -l)" >> "$OUTPUT_FILE"
echo "- Total Services: $(find "$LEGACY_DIR/app/Services" -name "*.php" 2>/dev/null | wc -l)" >> "$OUTPUT_FILE"

echo ""
echo "Feature extraction complete!"
echo "Results saved to: $OUTPUT_FILE"
echo ""
echo "You can now use this file as a reference when rebuilding the application."