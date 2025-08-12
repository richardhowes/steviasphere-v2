#!/bin/bash

# SteviaSphere Dependency Analysis Script
# Analyzes the legacy codebase to understand package dependencies and versions

LEGACY_DIR="."
OUTPUT_DIR="./rebuild-docs"
OUTPUT_FILE="$OUTPUT_DIR/DEPENDENCIES_ANALYSIS.md"

# Check if legacy directory exists
if [ ! -d "$LEGACY_DIR" ]; then
    echo "Error: Legacy directory not found at $LEGACY_DIR"
    echo "Please ensure you've renamed the current directory to 'steviasphere-legacy'"
    exit 1
fi

echo "Analyzing dependencies from legacy codebase..."
echo "Output will be saved to: $OUTPUT_FILE"

# Start creating the dependencies analysis
cat > "$OUTPUT_FILE" << 'EOF'
# Dependencies Analysis - Legacy System

Generated on: $(date)

## Table of Contents
1. [PHP Dependencies (Composer)](#php-dependencies-composer)
2. [JavaScript Dependencies (NPM)](#javascript-dependencies-npm)
3. [Configuration Files](#configuration-files)
4. [Environment Variables](#environment-variables)
5. [External Services](#external-services)

---

EOF

# Extract PHP Dependencies
echo "## PHP Dependencies (Composer)" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

if [ -f "$LEGACY_DIR/composer.json" ]; then
    echo "### Required Packages" >> "$OUTPUT_FILE"
    echo '```json' >> "$OUTPUT_FILE"
    php -r '
        $json = json_decode(file_get_contents("'$LEGACY_DIR'/composer.json"), true);
        foreach($json["require"] as $package => $version) {
            echo "\"$package\": \"$version\"\n";
        }
    ' >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
    
    echo "### Dev Packages" >> "$OUTPUT_FILE"
    echo '```json' >> "$OUTPUT_FILE"
    php -r '
        $json = json_decode(file_get_contents("'$LEGACY_DIR'/composer.json"), true);
        foreach($json["require-dev"] as $package => $version) {
            echo "\"$package\": \"$version\"\n";
        }
    ' >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
fi

# Extract JavaScript Dependencies
echo "## JavaScript Dependencies (NPM)" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

if [ -f "$LEGACY_DIR/package.json" ]; then
    echo "### Production Dependencies" >> "$OUTPUT_FILE"
    echo '```json' >> "$OUTPUT_FILE"
    node -e '
        const pkg = require("'$LEGACY_DIR'/package.json");
        Object.entries(pkg.dependencies || {}).forEach(([name, version]) => {
            console.log(`"${name}": "${version}"`);
        });
    ' >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
    
    echo "### Dev Dependencies" >> "$OUTPUT_FILE"
    echo '```json' >> "$OUTPUT_FILE"
    node -e '
        const pkg = require("'$LEGACY_DIR'/package.json");
        Object.entries(pkg.devDependencies || {}).forEach(([name, version]) => {
            console.log(`"${name}": "${version}"`);
        });
    ' >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
fi

# Extract Configuration Files
echo "## Configuration Files" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
echo "### Available Config Files" >> "$OUTPUT_FILE"
echo '```' >> "$OUTPUT_FILE"
if [ -d "$LEGACY_DIR/config" ]; then
    ls -1 "$LEGACY_DIR"/config/*.php | xargs -n1 basename | sort >> "$OUTPUT_FILE"
fi
echo '```' >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

# Extract Environment Variables
echo "## Environment Variables" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
echo "### Variables Used in .env.example" >> "$OUTPUT_FILE"
echo '```bash' >> "$OUTPUT_FILE"
if [ -f "$LEGACY_DIR/.env.example" ]; then
    grep -E "^[A-Z_]+=" "$LEGACY_DIR/.env.example" | cut -d'=' -f1 | sort | uniq >> "$OUTPUT_FILE"
fi
echo '```' >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

# Extract External Services from config/services.php
echo "## External Services" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"
if [ -f "$LEGACY_DIR/config/services.php" ]; then
    echo "### Configured Services" >> "$OUTPUT_FILE"
    echo '```php' >> "$OUTPUT_FILE"
    grep -E "^\s*'[a-z_]+'\s*=>" "$LEGACY_DIR/config/services.php" | sed "s/^\s*//" >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
fi
echo "" >> "$OUTPUT_FILE"

# Analyze specific integrations
echo "## Specific Integrations Found" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

# Check for WorkOS
if grep -q "workos" "$LEGACY_DIR/composer.json" 2>/dev/null; then
    echo "- **WorkOS**: Enterprise SSO integration" >> "$OUTPUT_FILE"
fi

# Check for Spatie packages
echo "### Spatie Packages" >> "$OUTPUT_FILE"
grep "spatie/" "$LEGACY_DIR/composer.json" 2>/dev/null | sed 's/.*"spatie/- spatie/' | sed 's/":.*//' >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

# Check for Payment processors
if grep -q "stripe\|paypal\|square" "$LEGACY_DIR/composer.json" 2>/dev/null; then
    echo "### Payment Processing" >> "$OUTPUT_FILE"
    grep -E "stripe|paypal|square" "$LEGACY_DIR/composer.json" | sed 's/.*"/- /' | sed 's/":.*//' >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
fi

# Check for Queue drivers
echo "### Queue Configuration" >> "$OUTPUT_FILE"
if [ -f "$LEGACY_DIR/config/queue.php" ]; then
    echo '```php' >> "$OUTPUT_FILE"
    grep "'default' =>" "$LEGACY_DIR/config/queue.php" | head -1 >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
fi
echo "" >> "$OUTPUT_FILE"

# Check for Cache drivers
echo "### Cache Configuration" >> "$OUTPUT_FILE"
if [ -f "$LEGACY_DIR/config/cache.php" ]; then
    echo '```php' >> "$OUTPUT_FILE"
    grep "'default' =>" "$LEGACY_DIR/config/cache.php" | head -1 >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
fi
echo "" >> "$OUTPUT_FILE"

# Check for Broadcasting
echo "### Broadcasting Configuration" >> "$OUTPUT_FILE"
if [ -f "$LEGACY_DIR/config/broadcasting.php" ]; then
    echo '```php' >> "$OUTPUT_FILE"
    grep "'default' =>" "$LEGACY_DIR/config/broadcasting.php" | head -1 >> "$OUTPUT_FILE"
    echo '```' >> "$OUTPUT_FILE"
fi
echo "" >> "$OUTPUT_FILE"

echo ""
echo "Dependency analysis complete!"
echo "Results saved to: $OUTPUT_FILE"