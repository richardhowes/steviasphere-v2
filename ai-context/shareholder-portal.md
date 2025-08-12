# Shareholder Portal - AI Context

## Overview
The shareholder portal provides investors and shareholders with access to company performance metrics, share certificates, dividend information, and corporate reports.

## Portal Access Scope

### Accessible Entities
Shareholders should ONLY see:
- Their share certificates and ownership details
- Dividend payment history
- Company financial reports (public/shareholder level)
- Annual reports and presentations
- Meeting notices and voting rights
- Company announcements
- ESG (Environmental, Social, Governance) reports

### Restricted Access
Shareholders should NEVER see:
- Operational details (specific farms, growers)
- Customer-specific information
- Detailed cost breakdowns
- Employee information
- System administration
- Competitive sensitive data

## Key Features

### 1. Dashboard
**Widgets:**
- Portfolio summary (shares owned, current value)
- Recent dividends
- Company performance metrics
- Stock price chart (if applicable)
- Upcoming meetings
- Latest announcements
- Document notifications

### 2. Share Management
```php
// New feature - no direct legacy equivalent
```

**Features:**
- View share certificates
- Ownership history
- Share class details
- Transfer history
- Download certificates (PDF)
- Request physical certificates

**Share Information:**
- Certificate number
- Issue date
- Number of shares
- Share class (Common/Preferred)
- Voting rights
- Transfer restrictions

### 3. Dividend Management
**Features:**
- Dividend payment history
- Payment method preferences
- Tax documentation
- Dividend reinvestment options
- Projected dividends
- Annual dividend summary

### 4. Financial Reports
**Available Reports:**
- Quarterly financial statements
- Annual reports
- Auditor reports
- Management discussion & analysis
- Budget vs actual (high level)
- Revenue trends
- Production summaries

### 5. Corporate Governance
**Features:**
- Board of directors information
- Meeting calendar
- Meeting minutes
- Voting portal
- Proxy voting
- Resolutions archive
- Corporate policies

### 6. ESG & Sustainability
**Reports:**
- Environmental impact reports
- Sustainability metrics
- Social responsibility initiatives
- Carbon footprint data
- Water usage statistics
- Community engagement

## Authentication & Authorization

### Login Flow
```php
Route::post('/api/v1/portal/shareholder/login', [ShareholderAuthController::class, 'login']);
```

### Permissions
```php
$shareholder->givePermissionTo([
    'view-own-shares',
    'view-dividends',
    'view-company-reports',
    'view-meetings',
    'vote-in-meetings',
    'download-certificates'
]);
```

## API Endpoints

### Shareholder-Specific Routes
```php
Route::prefix('api/v1/portal/shareholder')->middleware(['auth:shareholder'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [ShareholderDashboardController::class, 'index']);
    
    // Shares
    Route::get('/shares', [ShareholderShareController::class, 'index']);
    Route::get('/certificates/{certificate}', [ShareholderShareController::class, 'certificate']);
    
    // Dividends
    Route::get('/dividends', [ShareholderDividendController::class, 'index']);
    Route::get('/dividends/{year}/summary', [ShareholderDividendController::class, 'summary']);
    
    // Reports
    Route::get('/reports', [ShareholderReportController::class, 'index']);
    Route::get('/reports/{report}/download', [ShareholderReportController::class, 'download']);
    
    // Meetings
    Route::get('/meetings', [ShareholderMeetingController::class, 'index']);
    Route::post('/meetings/{meeting}/vote', [ShareholderMeetingController::class, 'vote']);
});
```

## UI/UX Considerations

### Design Principles
- Professional, corporate design
- Data visualization focus
- Document-centric interface
- Secure feel
- Accessibility compliant

### Component Structure
```vue
shareholder/components/ShareCertificate.vue
shareholder/components/DividendChart.vue
shareholder/components/FinancialSummary.vue
shareholder/components/VotingBallot.vue
```

## Security Considerations

- Enhanced authentication (2FA mandatory)
- Document watermarking
- Audit trail for all access
- Encrypted document storage
- Session monitoring
- IP restriction options

## Testing Scenarios

1. **Authentication**: Secure login with 2FA
2. **Document Access**: Verify proper permissions
3. **Voting System**: Test voting workflows
4. **Report Generation**: Validate data accuracy
5. **Dividend Calculations**: Verify payment accuracy

## Reference Implementation

Since this is a new portal, reference:
- Customer portal patterns for UI
- Admin reporting features for data
- Implement with focus on compliance and security