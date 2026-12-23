# FoodieHub

A food ordering web application (Zomato/Swiggy-style) with customer and admin roles, a cart, online payments in Razorpay test mode, Cash on Delivery and order status tracking.

# Features

<!-- **Customer** -->
- Register, log in and log out
- Browse and search restaurants by name or cuisine
- View restaurant menus with veg / non-veg labels
- AJAX cart (no page reload) that allows dishes from one restaurant at a time
- Free delivery on orders above ₹100
- Checkout with delivery details
- Pay online with Razorpay (test mode) or choose Cash on Delivery
- My Orders page with live order status (updates every 10 seconds)

<!-- **Admin** -->
- Add and delete restaurants and dishes, with image upload
- View all orders and update their status: placed, preparing, out for delivery, delivered
- See which orders need cash collected on delivery

<!-- **Security and design** -->
- Passwords hashed with `password_hash`
- CSRF protection on all forms and AJAX requests
- Role-based access using CodeIgniter filters
- Totals are always recalculated on the server from database prices
- Razorpay payment signature is verified on the server before an order is marked paid
- Order items store the dish name and price at the time of ordering

## Tech Stack
CodeIgniter 4, PHP, MySQL, jQuery (AJAX), Bootstrap 5, Razorpay API

## Screenshots

| Home | Menu |
|---|---|
| ![Home](screenshots/home.png) | ![Menu](screenshots/menu.png) |

| Cart | Checkout |
|---|---|
| ![Cart](screenshots/cart.png) | ![Checkout](screenshots/checkout.png) |

| My Orders | Admin Orders |
|---|---|
| ![My Orders](screenshots/my-orders.png) | ![Admin Orders](screenshots/admin-orders.png) |

## Setup

1. Clone the repository
   
   git clone https://github.com/yourusername/FoodieHub.git
   cd FoodieHub
   
2. Install dependencies
   
   composer install
   
3. Copy `.env.example` to `.env` and fill in your database details and Razorpay **test** keys
   
   RAZORPAY_KEY_ID = rzp_test_xxxxxxxx
   RAZORPAY_KEY_SECRET = xxxxxxxx
   
4. Create a MySQL database and import `database/schema.sql`
5. Start the server
   
   php spark serve
   
6. Open `http://localhost:8080`

To get an admin account, register a user and then run in MySQL:
<!-- sql -->
UPDATE users SET role = 'admin' WHERE email = 'your@email.com';


## Notes
- Online payments run in **Razorpay test mode**, so no real money is charged.
- Use Razorpay's test card and netbanking details from their documentation.

## Future Improvements
- Ratings and reviews
- Coupon codes
- Restaurant-owner and delivery-partner roles
- Saved addresses and reorder
- Email notifications