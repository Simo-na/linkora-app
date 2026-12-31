# LINKORA

LINKORA is a PHP/MySQL service marketplace for connecting Cameroonian customers with registered service providers. This independent implementation uses only the `linkora_ai_test` database.

## Phase 1 setup

1. Start Apache and MySQL from XAMPP.
2. In phpMyAdmin, import [database/linkora_ai_test.sql](database/linkora_ai_test.sql).
3. Phase 2 will add the PHP configuration and pages. The eventual local URL is `http://localhost/linkora_ai_test/`.

## Seed accounts

All demonstration accounts use password: `Linkora@123`

| Role | Email |
| --- | --- |
| Admin | `admin@linkora.test` |
| Provider | `jean@linkora.test` |
| Provider | `estelle@linkora.test` |
| Customer | `nadia@linkora.test` |
| Customer | `marc@linkora.test` |

## Data model

`users` owns authentication, account status and roles. Every provider user has exactly one `provider_profiles` record, which owns public professional details and weekly `provider_availability`. A provider profile owns services; each service belongs to one category.

`service_requests` is the workflow record joining one customer, provider profile and service. `reviews` has a unique request key, enforcing at most one review per completed job. `notifications` optionally link to requests. `favorites` supports exactly one target type per row (provider or service), and unique keys prevent duplicates.

`password_reset_tokens` stores only hashed, expiring, single-use reset tokens. `reports` provides a polymorphic target reference so it can cover providers, services, reviews or other content without fragile foreign keys. `admin_activity_logs` records auditable actions by administrators.

## Planned file tree

```text
linkora_ai_test/
├── index.php
├── login.php
├── register.php
├── logout.php
├── forgot_password.php
├── reset_password.php
├── README.md
├── config/
│   ├── config.php
│   ├── database.php
│   └── constants.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   ├── auth.php
│   ├── customer_auth.php
│   ├── provider_auth.php
│   ├── admin_auth.php
│   ├── functions.php
│   └── notifications.php
├── assets/
│   ├── css/{style,auth,dashboard,marketplace,provider,admin}.css
│   ├── js/{main,auth,marketplace,provider,notifications}.js
│   └── images/
├── customer/
│   ├── dashboard.php
│   ├── marketplace.php
│   ├── providers.php
│   ├── provider_profile.php
│   ├── request_service.php
│   ├── my_requests.php
│   ├── request_details.php
│   ├── favorites.php
│   ├── notifications.php
│   ├── profile.php
│   ├── reviews.php
│   └── settings.php
├── provider/
│   ├── dashboard.php
│   ├── profile.php
│   ├── edit_profile.php
│   ├── services.php
│   ├── add_service.php
│   ├── edit_service.php
│   ├── incoming_requests.php
│   ├── request_details.php
│   ├── availability.php
│   ├── completed_jobs.php
│   ├── reviews.php
│   ├── notifications.php
│   └── settings.php
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── users.php
│   ├── providers.php
│   ├── customers.php
│   ├── categories.php
│   ├── services.php
│   ├── requests.php
│   ├── reviews.php
│   ├── reports.php
│   ├── notifications.php
│   ├── activity_logs.php
│   └── settings.php
├── actions/
│   ├── register.php
│   ├── login.php
│   ├── create_request.php
│   ├── update_request.php
│   ├── add_service.php
│   ├── update_service.php
│   ├── delete_service.php
│   ├── update_profile.php
│   ├── submit_review.php
│   ├── favorite.php
│   ├── notification.php
│   └── admin_actions.php
├── uploads/{profiles,services}/
└── database/linkora_ai_test.sql
```

The final implementation will keep this conventional PHP structure, with shared authorization and escaping helpers in `includes/`, centralized PDO configuration in `config/`, and all state-changing operations in `actions/`. This separates display from server-side workflow enforcement without introducing a framework.

## WHERE TO UPLOAD IMAGES

### Service images

Provider-uploaded service images are stored automatically in:

`C:\xampp\htdocs\linkora_ai_test\uploads\services\`

Use the provider **Add service** or **Edit service** page. Images may be JPG, JPEG, PNG, or WEBP, up to 5 MB. The database stores the generated relative path in `services.service_image`; filenames are randomized for security. Recommended source size: 1200 x 800 pixels, 3:2 ratio.

### Category images

Administrators upload category images from **Admin > Categories**. Files are stored automatically in:

`C:\xampp\htdocs\linkora_ai_test\uploads\categories\`

The database stores the generated relative path in `categories.category_image`. Recommended source size: 1200 x 800 pixels, 3:2 ratio. Use descriptive category content such as plumbing, electrical, or cleaning; the uploaded filename does not need to match the category because the system generates a safe filename.

### Static image folders

Optional manually managed assets belong in:

| Purpose | Folder | Recommended size | Appears in |
| --- | --- | --- | --- |
| Logo | `C:\xampp\htdocs\linkora_ai_test\assets\images\logo\` | SVG or 400 x 120 | Branding and navigation |
| Static services | `C:\xampp\htdocs\linkora_ai_test\assets\images\services\` | 1200 x 800, 3:2 | Future static service assets |
| Static categories | `C:\xampp\htdocs\linkora_ai_test\assets\images\categories\` | 1200 x 800, 3:2 | Future static category assets |
| Defaults | `C:\xampp\htdocs\linkora_ai_test\assets\images\defaults\` | 1200 x 800, 3:2 | Future fallback assets |
| Banners | `C:\xampp\htdocs\linkora_ai_test\assets\images\banners\` | 1920 x 800 | Future hero/banner areas |
| Testimonials | `C:\xampp\htdocs\linkora_ai_test\assets\images\testimonials\` | 600 x 600 | Future testimonial assets |

Use lowercase names with hyphens or underscores, for example `home-cleaning.jpg`. Static assets are not currently database-driven. Provider profile pictures remain managed by PHP and are stored in `C:\xampp\htdocs\linkora_ai_test\uploads\profiles\`.

### Current seeded image records

| Record type | Database record | Upload location |
| --- | --- | --- |
| Service | Emergency Leak Repair, ID 1 | `uploads/services/` |
| Service | Bathroom Fixture Installation, ID 2 | `uploads/services/` |
| Service | Bridal Makeup at Home, ID 3 | `uploads/services/` |
| Service | Natural Hair Styling, ID 4 | `uploads/services/` |
| Category | Plumbing through Other, IDs 1-15 | `uploads/categories/` |

### Payment images

Payment brand visuals are stored in `C:\xampp\htdocs\linkora_ai_test\assets\images\payment\`:

- `mtn-mobile-money.svg` for MTN Mobile Money cards.
- `orange-money.svg` for Orange Money cards.

Recommended display size is 640 x 360 (16:9). These are local interface assets, not payment credentials or gateway integrations. The payment page remains disabled until a real provider integration is added.

### Simbock service area

The customer provider map opens around Simbock, Yaounde at zoom 14. Nearby search uses real browser/provider coordinates and supports 1, 3, 5, and 10 km radii. Provider locations more than 8 km from the configured Simbock center are rejected server-side. The map uses Leaflet and OpenStreetMap and does not fabricate a boundary or local place names.

### Support

Support is separate from customer-provider messaging. Customers use `customer/support.php`, providers use `provider/support.php`, and administrators manage tickets at `admin/support.php`. Ticket ownership is enforced server-side, replies are stored in `support_messages`, and statuses are `open`, `in_progress`, `resolved`, or `closed`.
