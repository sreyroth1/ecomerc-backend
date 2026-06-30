# Role-Based Authentication System - Setup Guide

## Overview
The backend now has a complete role-based authentication system with proper separation between admin and customer roles.

## What Was Fixed

### 1. **User Model** (`app/Models/User.php`)
- Added role constants: `ROLE_ADMIN` and `ROLE_CUSTOMER`
- Added helper methods: `isAdmin()` and `isCustomer()`
- Role field is mass assignable

### 2. **Authentication Controller** (`app/Http/Controllers/Api/AuthApiController.php`)
- **Registration**: Now automatically assigns `customer` role to new users
- **Login**: Returns user data with role information
- **Profile**: Returns authenticated user with role
- All responses now include only safe user data (id, name, email, role)

### 3. **Admin Middleware** (`app/Http/Middleware/AdminMiddleware.php`)
- Protects admin routes
- Returns 403 error if non-admin user tries to access
- Works with Sanctum authentication

### 4. **Admin API Controller** (`app/Http/Controllers/Api/AdminApiController.php`)
- Complete CRUD operations for:
  - Dashboard statistics
  - Products (create, read, update, delete)
  - Categories (create, read, update, delete)
  - Orders (read, update status)
  - Users (read)

### 5. **API Routes** (`routes/api.php`)
- Public routes: Products, categories, login, register
- Protected routes (auth:sanctum): Profile, cart, orders, wishlist
- Admin routes (auth:sanctum + AdminMiddleware): All admin operations

### 6. **Frontend API Service** (`../online-shop-frontend/src/services/api.js`)
- Added complete `adminAPI` object with all admin endpoints
- Maintains existing customer APIs

### 7. **Frontend Auth Context** (`../online-shop-frontend/src/context/AuthContext.jsx`)
- Added `isAdmin` and `isCustomer` boolean flags
- Available throughout the app via `useAuth()` hook

## Test Users

The database seeder creates two test users:

### Admin User
- **Email**: `admin@example.com`
- **Password**: `password`
- **Role**: `admin`

### Customer User
- **Email**: `test@example.com`
- **Password**: `password`
- **Role**: `customer`

## How to Use

### 1. Setup Database
```bash
# Run migrations
php artisan migrate

# Seed database with test users
php artisan db:seed
```

### 2. Test Admin Login
```javascript
// In your frontend login component
const login = async (email, password) => {
  const response = await authAPI.login({ email, password });
  const { user, token } = response.data;
  
  // Check if user is admin
  if (user.role === 'admin') {
    // Redirect to admin dashboard
    navigate('/admin/dashboard');
  } else {
    // Redirect to customer home
    navigate('/');
  }
};
```

### 3. Use Role Checks in Frontend
```javascript
import { useAuth } from './context/AuthContext';

function MyComponent() {
  const { user, isAdmin, isCustomer } = useAuth();
  
  return (
    <div>
      {isAdmin && <AdminPanel />}
      {isCustomer && <CustomerPanel />}
    </div>
  );
}
```

### 4. Access Admin APIs
```javascript
import { adminAPI } from './services/api';

// Get dashboard stats
const dashboardData = await adminAPI.getDashboard();

// Get all products
const products = await adminAPI.getProducts();

// Create new product
const newProduct = await adminAPI.createProduct({
  name: 'New Product',
  description: 'Description',
  price: 99.99,
  stock: 100,
  category_id: 1,
  image: file // optional
});
```

## API Endpoints

### Public Endpoints
- `GET /api/categories` - List all categories
- `GET /api/products` - List all products
- `GET /api/products/{id}` - Get single product
- `POST /api/register` - Register new customer
- `POST /api/login` - Login user

### Protected Endpoints (Any Authenticated User)
- `GET /api/user` - Get current user
- `GET /api/profile` - Get user profile
- `PUT /api/profile` - Update profile
- `PUT /api/change-password` - Change password
- `POST /api/logout` - Logout
- `GET /api/cart` - Get user cart
- `POST /api/cart` - Add to cart
- `PUT /api/cart/{id}` - Update cart item
- `DELETE /api/cart/{id}` - Remove from cart
- `POST /api/checkout` - Checkout
- `GET /api/orders` - Get user orders
- `GET /api/orders/{id}` - Get single order
- `GET /api/wishlist` - Get wishlist
- `POST /api/wishlist` - Add to wishlist
- `DELETE /api/wishlist/{id}` - Remove from wishlist
- `POST /api/reviews` - Add review

### Admin Endpoints (Admin Only)
- `GET /api/admin/dashboard` - Get dashboard stats
- `GET /api/admin/products` - List all products (paginated)
- `POST /api/admin/products` - Create product
- `PUT /api/admin/products/{id}` - Update product
- `DELETE /api/admin/products/{id}` - Delete product
- `GET /api/admin/categories` - List all categories
- `POST /api/admin/categories` - Create category
- `PUT /api/admin/categories/{id}` - Update category
- `DELETE /api/admin/categories/{id}` - Delete category
- `GET /api/admin/orders` - List all orders
- `GET /api/admin/orders/{id}` - Get single order
- `PUT /api/admin/orders/{id}/status` - Update order status
- `GET /api/admin/users` - List all users
- `GET /api/admin/users/{id}` - Get single user

## Security Features

1. **Role-based access**: AdminMiddleware checks user role before allowing access
2. **Token authentication**: All protected routes require valid Sanctum token
3. **Data sanitization**: User responses only include safe fields (no password)
4. **Authorization checks**: Admin can't be created via registration (must be seeded)
5. **Input validation**: All endpoints validate input data

## Creating Admin Users

To create additional admin users, you have two options:

### Option 1: Database Seeder
Edit `database/seeders/DatabaseSeeder.php` and add more admin users.

### Option 2: Tinker
```bash
php artisan tinker
>>> App\Models\User::create([
...     'name' => 'New Admin',
...     'email' => 'admin2@example.com',
...     'password' => bcrypt('password'),
...     'role' => 'admin'
... ]);
```

### Option 3: Direct Database
```sql
INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES ('New Admin', 'admin2@example.com', '$2y$10$...', 'admin', NOW(), NOW());
```

## Troubleshooting

### Issue: "Unauthorized. Admin access required."
**Solution**: Make sure you're logged in as an admin user (role = 'admin')

### Issue: Role not showing in user data
**Solution**: The backend now includes role in all authentication responses

### Issue: Can't access admin routes
**Solution**: 
1. Check that AdminMiddleware is applied to routes
2. Verify user has 'admin' role in database
3. Ensure token is being sent in Authorization header

## Next Steps

1. Create admin dashboard pages in frontend
2. Add role-based route protection in frontend
3. Create admin UI components (product management, order management, etc.)
4. Add role display in navbar/user menu
5. Implement admin-specific features

## Testing

Test the role system:

1. **Test Customer Registration**:
   ```bash
   POST /api/register
   {
     "name": "John Doe",
     "email": "john@example.com",
     "password": "password123",
     "password_confirmation": "password123"
   }
   ```
   Expected: User created with role = 'customer'

2. **Test Admin Login**:
   ```bash
   POST /api/login
   {
     "email": "admin@example.com",
     "password": "password"
   }
   ```
   Expected: Login successful, user.role = 'admin'

3. **Test Admin Route Access**:
   ```bash
   GET /api/admin/dashboard
   Headers: Authorization: Bearer {admin_token}
   ```
   Expected: Dashboard data returned

4. **Test Customer Access to Admin Route**:
   ```bash
   GET /api/admin/dashboard
   Headers: Authorization: Bearer {customer_token}
   ```
   Expected: 403 Unauthorized

## Summary

The role system is now fully functional:
- ✅ Users have roles (admin/customer)
- ✅ Registration assigns customer role
- ✅ Login returns role information
- ✅ Admin middleware protects admin routes
- ✅ Admin API controller handles all admin operations
- ✅ Frontend has role checking capabilities
- ✅ Test users are seeded in database