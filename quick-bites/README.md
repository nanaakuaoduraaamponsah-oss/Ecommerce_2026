# Quick Bites – E-Commerce Project

Quick Bites is a full-stack food ordering and event catering web application. It allows customers to browse food products, create customised fruit juice blends, order combo meals, make online payments and request catering services for events. It also provides an administrative area for managing products, orders, juice ingredients, combos and event bookings.

The application is built with PHP and MySQL, using a Model–View–Controller (MVC)-style structure to separate application logic, database operations and page presentation.

## Links

* **Live Server:** http://169.239.251.102:442/~akua.amponsah/ecommerce-class/quick-bites/
* **YouTube Demo:** https://youtu.be/Mz_DiIHBSOs

## Features

### Customer-Facing Features

#### Home Page

* Introduces the Quick Bites food ordering service.
* Provides navigation to the menu, juice studio, event booking and customer account pages.
* Highlights selected products and available offerings.

#### Menu and Product Browsing

* Displays available food and drink products by category.
* Allows customers to open individual product pages.
* Shows product descriptions, prices and images.
* Supports adding products to the shopping cart.

#### Shopping Cart

* Displays selected products, customised juice mixes and combo meals.
* Allows customers to update item quantities or remove items.
* Calculates item subtotals and the cart total.
* Preserves cart information for the checkout process.

#### Customer Registration and Login

* Allows customers to create accounts and sign in.
* Validates registration details, including email and password requirements.
* Uses password hashing for stored passwords.
* Includes logout functionality and session-based authentication.
* Applies a temporary login lockout after repeated unsuccessful attempts.

#### Juice Mix Studio

* Allows customers to create personalised fruit juice blends.
* Supports a selection of available fruits, with a maximum of three fruits per blend.
* Offers sweetness options: no sugar, less sweet, normal and extra sweet.
* Offers ice options: no ice, light ice and regular ice.
* Supports regular and large sizes, with pricing adjustments.
* Calculates the price based on the selected fruits and size.
* Allows signed-in customers to save favourite blends and add saved or featured mixes to their cart.

#### Combo Meals

* Displays available meal combinations.
* Allows customers to add combo packages to their cart.
* Supports administrative management of combo details, prices, availability and included products.
* Supports time-based availability for selected combos.

#### Checkout and Order Management

* Allows customers to choose pickup or delivery.
* Collects the customer's contact number and delivery address where applicable.
* Calculates the delivery fee for delivery orders.
* Records order items and order totals.
* Provides an order confirmation/details page and customer order history.
* Displays order progress using status stages appropriate to pickup or delivery.

#### Online Payments

* Integrates with Paystack for online payments.
* Initialises transactions and redirects customers to Paystack's hosted payment page.
* Verifies transactions with Paystack rather than relying only on the browser redirect.
* Uses a callback and webhook to process payment outcomes.
* Supports payment of eligible event-booking deposits after an administrator confirms the booking.

#### Event Catering Bookings

* Allows signed-in customers to submit catering requests for weddings, funerals, school events, corporate functions, birthdays and other occasions.
* Collects event date, time, venue, guest count, contact number and notes.
* Allows customers to select menu items and servings per guest.
* Calculates food costs, applicable guest-count discounts, optional service fees and the required deposit.
* Supports standard, premium and custom package selections.
* Checks event-date availability before accepting a booking request.
* Provides booking details and booking history.

### Administrative Features

#### Admin Dashboard

* Provides an administrative entry point for managing the Quick Bites platform.
* Restricts administrative pages to users with the administrator role.

#### Product Management

* Allows administrators to view, create, edit and delete products.
* Supports product images, descriptions, prices, categories and availability.
* Allows products to be made available or unavailable.

#### Combo Management

* Allows administrators to create and edit combo meals.
* Supports adding products to combos, setting prices and descriptions, and controlling availability.
* Supports optional start and end times for combo availability.

#### Juice and Fruit Management

* Allows administrators to manage available fruits and their prices.
* Supports creating and editing featured juice mixes.
* Allows fruit availability and featured mixes to be managed.

#### Order Management

* Allows administrators to view customer orders and individual order details.
* Supports updating order statuses as orders move through the fulfilment process.

#### Event Booking Management

* Allows administrators to review event booking requests.
* Supports updating booking statuses.
* Provides controls for managing booking deposits.

## Technology Stack

### Backend

* **PHP 8.3** – Server-side application logic.
* **MySQL 8.0** – Relational database management.
* **PDO** – Database connectivity and prepared statements.
* **cURL** – Communication with the Paystack API.

### Frontend

* **HTML5** – Page structure and content.
* **CSS3** – Styling, layout and responsive presentation.
* **JavaScript** – Client-side interactions and form enhancements.

### External Service

* **Paystack** – Online payment processing.

## Application Structure

The project uses an MVC-style organisation:

* `app/config/` – Database and application configuration.
* `app/controllers/` – Handles requests, validates submitted data and coordinates application operations.
* `app/models/` – Contains database operations and business rules.
* `app/views/` – Contains customer and administrator pages.
* `app/views/layout/` – Shared page header and footer.
* `app/views/partials/` – Reusable page components, such as product cards and order lines.
* `public/` – Public entry point and browser-accessible assets.
* `public/css/` – Stylesheets.
* `public/js/` – JavaScript files.
* `public/uploads/products/` – Product image files used by the application.

The application is routed through `public/index.php`. The route table maps HTTP methods and URL paths to controller methods.

## Key Business Logic and Algorithms

1. **Cart Total Calculation**
Calculates the total cost of the items in a customer's cart using item prices, quantities and subtotals.
2. **Juice Mix Pricing**
Calculates the cost of a customised juice blend using a base price, selected fruit prices and any additional charge for a larger size.
3. **Juice Mix Validation**
Checks that a blend contains at least one available fruit and does not exceed the maximum number of fruits.
4. **Event Catering Quote Calculation**
Calculates the cost of selected food items across the requested number of guests. It applies the relevant guest-count discount and optional service fee, then calculates the deposit.
5. **Event Date Availability Check**
Checks the number of confirmed bookings on a requested date against the configured daily booking limit.
6. **Order Creation**
Creates an order and its associated order items within a database transaction. If an operation fails, the transaction is rolled back.
7. **Order Progress Tracking**
Displays the appropriate fulfilment stages for pickup and delivery orders.
8. **Payment Verification**
Verifies a transaction with Paystack and processes the returned payment status. The webhook provides a second notification route if a customer closes the payment page before returning to the website.
9. **Login Attempt Protection**
Tracks unsuccessful login attempts and temporarily locks further attempts after the configured threshold.
10. **Authentication and Access Control**
Uses sessions to identify signed-in users and checks user roles before granting access to administrator pages.

## Database Schema

The Quick Bites application uses the tables whose names begin with `qb_`. The database dump supplied with the project also contains older, non-Quick-Bites e-commerce tables; those tables are not included in this project schema summary.

| Table | Purpose |
| --- | --- |
| `qb_users` | Stores customer and administrator account details, including password hashes and user roles. |
| `qb_products` | Stores food and drink products, descriptions, prices, categories, images and availability. |
| `qb_fruits` | Stores fruit options, prices, display colours and availability for the juice studio. |
| `qb_juice_mixes` | Stores featured juice blends and customer-saved mixes, including fruit selections and preparation preferences. |
| `qb_combos` | Stores combo meal names, descriptions, prices, time availability and active status. |
| `qb_combo_items` | Links products to combo meals and stores the quantity of each product in a combo. |
| `qb_orders` | Stores customer order information, fulfilment type, status, delivery details, fees, totals and payment status. |
| `qb_order_items` | Stores the individual products, juice mixes or combos included in an order. |
| `qb_payments` | Stores payment references, amounts, payment status, payment type and transaction details. |
| `qb_event_bookings` | Stores customer event catering requests, event details, booking status, quote totals and deposit information. |
| `qb_booking_items` | Stores the menu items and servings selected for an event booking. |


## Database Relationships

* A user can have multiple orders, juice mixes and event bookings.
* An order can contain multiple order items.
* An order can have associated payment records.
* A combo can contain multiple products through `qb_combo_items`.
* An event booking can contain multiple selected menu items through `qb_booking_items`.

The database uses primary keys, indexes, unique constraints and foreign keys to organise records and maintain referential integrity.

## Security Features

* **Password Hashing:** Passwords are stored using PHP password hashing rather than plain text.
* **Prepared Statements:** PDO prepared statements are used for database operations to help prevent SQL injection.
* **CSRF Protection:** Forms that perform state-changing operations use CSRF tokens.
* **Input Validation:** Server-side validation is applied to important registration, checkout, juice and event-booking inputs.
* **Session Management:** Session IDs are regenerated after successful login to help prevent session fixation.
* **Role-Based Access Control:** Administrator functions are restricted to accounts with the administrator role.
* **Output Escaping:** Dynamic output is escaped using `htmlspecialchars()`.
* **Payment Verification:** Payment outcomes are verified with Paystack, and webhook requests are checked using their signature.
* **Security Headers:** The application sets headers including frame restrictions, content-type protection, referrer policy and a Content Security Policy.

## Usage

### 1. Create an Account

* Open the registration page.
* Enter your name, email address, phone number and password.
* Submit the form and sign in.

### 2. Browse the Menu

* Open the menu page.
* Browse available food and drink products.
* Select a product to view its details.
* Add products to your cart.

### 3. Create a Custom Juice

* Open the Juice Mix Studio.
* Select one to three available fruits.
* Choose sweetness, ice preference and size.
* Review the calculated price.
* Add the blend to the cart or save it as a favourite when signed in.

### 4. Add a Combo

* Browse the available combo meals.
* Select a combo and add it to your cart.

### 5. Place an Order

* Open the cart and proceed to checkout.
* Choose pickup or delivery.
* Enter the required contact and delivery details.
* Submit the order and proceed to the Paystack payment page.
* Return to the application to view the order and its payment status.

### 6. Request Event Catering

* Open the event booking page.
* Enter the event details and guest count.
* Select the menu items and servings required.
* Review the calculated quote and submit the request.
* View the booking in your booking history.
* Once the booking is confirmed, use the deposit payment option if enabled.

### 7. Manage the Platform

* Sign in using an administrator account.
* Open the admin dashboard.
* Manage products, combos, fruits, featured juice mixes, orders and event bookings.

## Contact

* **Developer:** Nana Akua Oduraa Amponsah
* **Email:** nanaakuaoduraaamponsah@gmail.com / akua.amponsah@ashesi.edu.gh
