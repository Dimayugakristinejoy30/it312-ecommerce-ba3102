# Users & Auth

> [!IMPORTANT]
> **BA 3102 · Group 3** owns this module.

## Team — Group 3
| | |
| --- | --- |
| Group GitHub account | @it312-ba3102-group3 |
| Members | 3 (names are in the class tracker) |

## Scope
Registration, login/logout, password reset, roles (customer/admin), profile, and saved addresses. Every other module depends on this one.

## Progress
**Difficulty:** Medium · starter about 25% done

> [!NOTE]
> **Already done in the starter: do not rebuild these.** Read this code first; your work builds on it.
>
> - [x] Login, register, logout
> - [x] `admin` middleware
> - [x] `addresses` table and `Address` model
> - [x] `UserService::find()` and `currentUser()`

**Your work: Must items (graded)**
- [x] 1. Forgot password and reset password pages (table `password_reset_tokens` exists; mail goes to the log)
- [x] 2. Profile page: edit name, email and password
- [x] 3. Address book: list, add, edit, delete, set one default
- [x] 4. `UserService::getDefaultAddress()` (Orders team and Shipping team need this) + feature tests for authentication, profile, password reset, addresses and the service

**Your work: Stretch items (bonus, after all Musts)**
- [ ] Email verification
- [ ] Admin user list with role change

## Interface provided — `App\Contracts\UserServiceInterface`
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `find` | `int $id` | `?User` | Done |
| `currentUser` | — | `?User` | Done |
| `getDefaultAddress` | `int $userId` | `?Address` | **Done** |

`getDefaultAddress` returns the user's marked default address, or their most recently added address if none is marked. It returns `null` if the user has no addresses or does not exist.

## Events
- Fires: Laravel's `PasswordReset` event after a successful password reset
- Listens to: none

## Dependencies used
None.

## Database
| Table | Columns | Migration file |
| --- | --- | --- |
| `users` (core) | id, name, email, password, role | `database/migrations/0001_01_01_000000_create_users_table.php` |
| `addresses` | user_id, recipient, phone, street, barangay, city, province, region, postal_code, is_default | `database/migrations/2026_01_02_000100_create_addresses_table.php` |

## Address-book behavior
- The first saved address becomes the default automatically.
- Setting another address as default unsets the previous default in a transaction.
- A default address cannot be deleted until another address is selected as default.

## Routes
| Method | URI | Controller@action | Middleware |
| --- | --- | --- | --- |
| GET/POST | `/login` | `AuthController@showLogin` / `login` | guest |
| GET/POST | `/register` | `AuthController@showRegister` / `register` | guest |
| POST | `/logout` | `AuthController@logout` | auth |
| GET/POST | `/forgot-password` | `AuthController@showForgotPasswordForm` / `sendResetLink` | guest |
| GET | `/reset-password/{token}` | `AuthController@showResetPasswordForm` | guest |
| POST | `/reset-password` | `AuthController@resetPassword` | guest |
| GET/PUT | `/account` | `ProfileController@edit` / `update` | auth |
| PUT | `/account/password` | `ProfileController@updatePassword` | auth |
| GET/POST | `/account/addresses` | `AddressController@index` / `store` | auth |
| GET/PUT/DELETE | `/account/addresses/{address}` | `AddressController@edit` / `update` / `destroy` | auth |
| PATCH | `/account/addresses/{address}/default` | `AddressController@setDefault` | auth |

## Setup and testing
- Seeded accounts: `admin@shop.test` / `password`, `customer@shop.test` / `password`
- Manual test: register a new account, log out, log in again, open `/admin` as the customer (expect 403)
- Password reset uses Laravel's password broker and configured mailer; with the default `log` mailer, inspect `storage/logs/laravel.log` for the reset notification.
- Automated tests: `php artisan test tests/Feature/Users/UsersAuthTest.php`

## Changelog
| Date | Change | PR # | Author |
| --- | --- | --- | --- |
| 2026-12-12 | Completed password broker flow, profile and address views, default-address service, and feature coverage | — | Group 3 |
