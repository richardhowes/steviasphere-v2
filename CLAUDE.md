# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

SteviaSphere V2 is a Laravel-based agricultural management system for stevia production. This is a clean rebuild of a legacy system, implementing a multi-portal architecture to manage the complete stevia supply chain from farming to export.

## Development Commands

### Backend Development
```bash
# Run complete development environment (server + queue + logs + vite)
composer run dev

# Run individual services
php artisan serve              # Development server only
php artisan queue:listen       # Queue worker
php artisan pail               # Real-time log viewer

# Database management
php artisan migrate            # Run migrations
php artisan migrate:fresh      # Reset and re-run migrations
php artisan db:seed           # Seed database

# Code quality
composer run pint             # Format PHP code (Laravel Pint)
composer run test             # Run Pest tests
php artisan test --filter TestName  # Run specific test
```

### Frontend Development
```bash
# Development
npm run dev                   # Start Vite dev server with HMR
npm run build                 # Production build
npm run build:ssr            # SSR build

# Code quality
npm run lint                  # Run ESLint
npm run format               # Format with Prettier
```

## Architecture

### Current Structure
The project uses Laravel 12 with Inertia.js 2.0 + Vue 3 + TypeScript. Key architectural decisions:

1. **Multi-Portal System**: Admin, Customer, Grower, and Shareholder portals
2. **API-First Design**: All functionality exposed through versioned APIs (`/api/v1/`)
3. **Service Layer Pattern**: Business logic separated from controllers
4. **Domain-Driven Design**: Business logic organized by domain (Farming, Processing, Factory, Quality, Customer)

### Directory Organization

**Backend (Laravel)**:
- `app/Http/Controllers/` - Thin controllers, delegate to services
- `app/Domain/` - Business logic organized by domain (planned)
- `app/Infrastructure/` - Technical implementations, repositories (planned)
- `app/Portal/` - Portal-specific logic (planned)

**Frontend (Vue/Inertia)**:
- `resources/js/pages/` - Page components (Inertia pages)
- `resources/js/components/` - Reusable Vue components
- `resources/js/components/ui/` - ShadCN-Vue UI components
- `resources/js/composables/` - Vue composition functions
- `resources/js/types/` - TypeScript type definitions
- `resources/js/layouts/` - Layout components

### Key Technologies
- **Backend**: Laravel 12, PHP 8.2+, SQLite/PostgreSQL
- **Frontend**: Vue 3.5, TypeScript, Tailwind CSS 4.1, ShadCN-Vue
- **Build Tools**: Vite, ESLint, Prettier, Laravel Pint
- **Testing**: Pest (PHP), SQLite in-memory for tests
- **Authentication**: Laravel Sanctum, Spatie Permissions

## Migration Strategy

The legacy codebase is available at `../steviasphere-legacy/` for reference. When migrating features:

1. **Study legacy implementation** for business rules and relationships
2. **Implement with modern patterns** (Service layer, Repository pattern)
3. **Maintain data relationships** from legacy migrations
4. **Add comprehensive tests** for each migrated feature
5. **Expose through API** with proper versioning

## Testing

```bash
# Run all tests
composer run test

# Run specific test file
php artisan test tests/Feature/ExampleTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter test_example_method
```

Tests use SQLite in-memory database. Create feature tests for HTTP endpoints and unit tests for business logic.

## Code Standards

Follow Laravel conventions and PSR-12. Key points:

1. **Controllers**: Plural resource names (`PostsController`), thin with service delegation
2. **Routes**: kebab-case URLs (`/open-source`), camelCase names (`->name('openSource')`)
3. **Validation**: Use Form Request classes for complex validation
4. **Services**: Business logic in service classes under `app/Domain/*/Services/`
5. **Repositories**: Data access through repository pattern
6. **Events**: Use Laravel events for cross-module communication

## Current Implementation Status

### Completed
- Basic Laravel setup with Inertia + Vue 3 + TypeScript
- Authentication system (login, register, password reset)
- ShadCN-Vue component library integration
- User profile management
- Dashboard structure with sidebar navigation
- Dark/light theme support
- Pest testing framework

### In Progress (Rebuild Phase)
- Multi-portal authentication guards
- Domain structure implementation
- Core farming domain (Fields, Harvests, Batches)
- API versioning and structure

## Important Context

This is a **rebuild project** (V2). The legacy system contains comprehensive business logic that should be referenced but reimplemented with modern patterns. Focus on:

1. Clean architecture with proper separation of concerns
2. Comprehensive testing for all business logic
3. API-first approach for all functionality
4. Maintainable, well-documented code

Refer to `rebuild-docs/REBUILD_GUIDE.md` and `rebuild-docs/REBUILD_CONTEXT.md` for detailed migration plans and architecture decisions.