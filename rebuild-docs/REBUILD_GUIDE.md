# SteviaSphere V2 Rebuild Guide

## Overview
This guide outlines the complete rebuild strategy for SteviaSphere, transforming it from a single-application experimental system into a production-ready multi-portal platform with proper architectural patterns.

## Project Structure
```
stevia-workspace/
├── steviasphere-v2/        # New clean Laravel installation
├── steviasphere-legacy/    # Current codebase (reference)
└── rebuild-docs/           # This documentation
```

## Key Objectives

### 1. Multi-Portal Architecture
- **Admin Portal**: Complete system management (enhanced current functionality)
- **Customer Portal**: Order management, shipment tracking, quality certificates
- **Grower Portal**: Harvest deliveries, test results, payment tracking
- **Shareholder Portal**: Share certificates, dividends, company reports

### 2. Technical Improvements
- API-first design with versioning
- Service layer for all business logic
- Repository pattern for data access
- Event-driven architecture
- Multi-tenant support with portal isolation
- Comprehensive test coverage
- Real-time notifications via WebSockets

## Development Phases

### Phase 1: Foundation (Week 1)
- Laravel installation with latest version
- Multi-auth setup with portal routing
- Base architecture implementation
- Shared component library
- API structure with versioning

### Phase 2: Core Domain (Weeks 2-3)
- Farming operations (Fields, Harvests, Batches)
- Processing workflows (Drying, Deleafing)
- Stock management system
- Event-driven stock movements

### Phase 3: Factory & Quality (Weeks 4-5)
- Factory operations (Bales, Containers)
- Laboratory management
- Quality control & testing
- Certificate generation

### Phase 4: Customer Features (Weeks 6-7)
- Customer management
- Order processing
- Shipment tracking
- Document management

### Phase 5: Portal Implementation (Weeks 8-9)
- Customer portal frontend
- Grower portal frontend
- Shareholder portal frontend
- Portal-specific APIs

### Phase 6: Integration & Testing (Week 10)
- Comprehensive seeder creation
- Integration testing
- Performance optimization
- Deployment preparation

## Architecture Decisions

### Backend Architecture
```
app/
├── Domain/                 # Business logic
│   ├── Farming/
│   ├── Processing/
│   ├── Factory/
│   ├── Quality/
│   └── Customer/
├── Infrastructure/         # Technical implementation
│   ├── Repositories/
│   ├── Services/
│   └── Events/
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/       # Versioned API
│   │   ├── Admin/
│   │   ├── Customer/
│   │   └── Grower/
│   └── Resources/         # API Resources
└── Portal/                # Portal-specific logic
    ├── Admin/
    ├── Customer/
    └── Grower/
```

### Frontend Architecture
```
resources/js/
├── shared/               # Shared across portals
│   ├── components/
│   ├── composables/
│   └── utils/
├── admin/               # Admin portal
│   ├── pages/
│   └── layouts/
├── customer/            # Customer portal
│   ├── pages/
│   └── layouts/
└── grower/             # Grower portal
    ├── pages/
    └── layouts/
```

## Key Improvements from Legacy

### 1. Service Layer
**Legacy**: Business logic in controllers
**New**: Dedicated service classes for all business operations

### 2. API Design
**Legacy**: Web-only routes
**New**: RESTful API with GraphQL option for complex queries

### 3. Authentication
**Legacy**: Single auth system
**New**: Multi-portal auth with role-based access per portal

### 4. Database Design
**Legacy**: Single database
**New**: Potential for database-per-portal with shared core

### 5. Testing
**Legacy**: Basic test coverage
**New**: Comprehensive unit, feature, and integration tests

## Development Strategy

### Sample Data Setup
Since this is a new system without legacy production data:
1. Create comprehensive seeders with realistic sample data
2. Generate test scenarios for each business domain
3. Include edge cases in seed data
4. Create factory classes for testing

### Feature Implementation Checklist
- [ ] All farming operations
- [ ] Processing workflows
- [ ] Stock management
- [ ] Quality control
- [ ] Customer management
- [ ] Order processing
- [ ] Reporting system
- [ ] QR code tracking

## Development Workflow

### For Each Feature:
1. Review legacy implementation
2. Extract business requirements
3. Design improved architecture
4. Implement with TDD approach
5. Create API endpoints
6. Build portal-specific frontend
7. Write comprehensive tests
8. Document API

### AI-Assisted Development
1. Reference legacy code for requirements
2. Use AI to generate boilerplate
3. Manually review and enhance
4. Ensure architectural compliance
5. Add comprehensive tests

## Success Metrics

### Technical Metrics
- 80%+ test coverage
- API response time < 200ms
- Frontend load time < 2s
- Zero critical security issues

### Business Metrics
- Feature parity with legacy system
- Support for 3 distinct user portals
- Real-time stock tracking
- Complete audit trail

## Tools & Technologies

### Backend
- Laravel 11.x (latest stable)
- PHP 8.3+
- PostgreSQL/MySQL
- Redis for caching
- Pusher/Soketi for WebSockets

### Frontend
- Vue 3.5+
- TypeScript
- Inertia.js 2.0+
- Tailwind CSS 3.4+
- ShadCN-Vue components

### DevOps
- Docker for local development
- GitHub Actions for CI/CD
- Laravel Forge/Vapor for deployment
- Sentry for error tracking

## Risk Mitigation

### Technical Risks
- **Data Loss**: Comprehensive backup strategy
- **Performance**: Early load testing
- **Security**: Regular security audits

### Business Risks
- **Feature Gaps**: Regular stakeholder reviews
- **User Adoption**: Phased rollout strategy
- **Timeline**: Buffer time in estimates

## Next Steps

1. Rename current directory to `steviasphere-legacy`
2. Create new Laravel project as `steviasphere-v2`
3. Set up git repositories
4. Begin Phase 1 implementation
5. Use legacy code as reference via AI prompts

## Contact & Support

For questions about the rebuild:
- Reference legacy code in: `../steviasphere-legacy/`
- Use AI context files in: `rebuild-docs/ai-context/`
- Follow checklist in: `REBUILD_CHECKLIST.md`