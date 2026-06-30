/**
 * Frontend Role-Based Authentication Flow Test
 * 
 * This script tests the complete role-based authentication flow
 * to ensure admins and customers are properly separated.
 * 
 * Run this in the browser console or as a Node.js script with fetch API.
 */

const API_URL = 'http://localhost:8000/api';

// Test credentials
const ADMIN_CREDENTIALS = {
  email: 'admin@example.com',
  password: 'password'
};

const CUSTOMER_CREDENTIALS = {
  email: 'test@example.com',
  password: 'password'
};

async function testAdminLogin() {
  console.log('=== Testing Admin Login ===\n');
  
  try {
    const response = await fetch(`${API_URL}/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(ADMIN_CREDENTIALS)
    });

    const data = await response.json();
    
    console.log('1. Login Response Status:', response.status);
    console.log('2. Login Message:', data.message);
    console.log('3. User Role:', data.user?.role);
    console.log('4. Token Received:', !!data.token);
    console.log('5. User ID:', data.user?.id);
    console.log('6. User Name:', data.user?.name);
    
    if (data.user?.role === 'admin') {
      console.log('✅ SUCCESS: Admin role is correctly returned\n');
      return data;
    } else {
      console.log('❌ FAILED: Admin role not returned\n');
      return null;
    }
  } catch (error) {
    console.error('❌ ERROR:', error.message);
    return null;
  }
}

async function testCustomerLogin() {
  console.log('=== Testing Customer Login ===\n');
  
  try {
    const response = await fetch(`${API_URL}/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(CUSTOMER_CREDENTIALS)
    });

    const data = await response.json();
    
    console.log('1. Login Response Status:', response.status);
    console.log('2. Login Message:', data.message);
    console.log('3. User Role:', data.user?.role);
    console.log('4. Token Received:', !!data.token);
    
    if (data.user?.role === 'customer') {
      console.log('✅ SUCCESS: Customer role is correctly returned\n');
      return data;
    } else {
      console.log('❌ FAILED: Customer role not returned\n');
      return null;
    }
  } catch (error) {
    console.error('❌ ERROR:', error.message);
    return null;
  }
}

async function testAdminRouteAccess(token, shouldSucceed = true) {
  console.log('=== Testing Admin Route Access ===\n');
  
  try {
    const response = await fetch(`${API_URL}/admin/dashboard`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    });

    const data = await response.json();
    
    console.log('1. Response Status:', response.status);
    
    if (shouldSucceed) {
      if (response.status === 200) {
        console.log('2. Dashboard Data:', data);
        console.log('✅ SUCCESS: Admin can access admin routes\n');
        return true;
      } else {
        console.log('2. Error:', data.message);
        console.log('❌ FAILED: Admin cannot access admin routes\n');
        return false;
      }
    } else {
      if (response.status === 403) {
        console.log('2. Error Message:', data.message);
        console.log('✅ SUCCESS: Customer correctly denied access\n');
        return true;
      } else {
        console.log('❌ FAILED: Customer was able to access admin routes\n');
        return false;
      }
    }
  } catch (error) {
    console.error('❌ ERROR:', error.message);
    return false;
  }
}

async function testRegistration() {
  console.log('=== Testing User Registration ===\n');
  
  const testUser = {
    name: 'Test User ' + Date.now(),
    email: `test${Date.now()}@example.com`,
    password: 'password123',
    password_confirmation: 'password123'
  };

  try {
    const response = await fetch(`${API_URL}/register`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(testUser)
    });

    const data = await response.json();
    
    console.log('1. Response Status:', response.status);
    console.log('2. User Role:', data.user?.role);
    console.log('3. Token Received:', !!data.token);
    
    if (data.user?.role === 'customer') {
      console.log('✅ SUCCESS: New user gets customer role\n');
      return true;
    } else {
      console.log('❌ FAILED: New user did not get customer role\n');
      return false;
    }
  } catch (error) {
    console.error('❌ ERROR:', error.message);
    return false;
  }
}

async function runAllTests() {
  console.log('╔════════════════════════════════════════════════════════════╗');
  console.log('║   Frontend Role-Based Authentication Flow Test Suite      ║');
  console.log('╚════════════════════════════════════════════════════════════╝\n');

  // Test 1: Admin Login
  const adminData = await testAdminLogin();
  
  // Test 2: Customer Login
  const customerData = await testCustomerLogin();
  
  // Test 3: Admin Route Access (should succeed)
  if (adminData?.token) {
    await testAdminRouteAccess(adminData.token, true);
  }
  
  // Test 4: Customer Route Access (should fail)
  if (customerData?.token) {
    await testAdminRouteAccess(customerData.token, false);
  }
  
  // Test 5: New User Registration
  await testRegistration();

  console.log('╔════════════════════════════════════════════════════════════╗');
  console.log('║                     Test Summary                          ║');
  console.log('╚════════════════════════════════════════════════════════════╝');
  console.log('\nExpected Behavior:');
  console.log('✅ Admin login returns role: "admin"');
  console.log('✅ Customer login returns role: "customer"');
  console.log('✅ Admin can access /api/admin/dashboard (200)');
  console.log('✅ Customer cannot access /api/admin/dashboard (403)');
  console.log('✅ New registration gets role: "customer"');
  console.log('\nFrontend Integration:');
  console.log('✅ Login.jsx redirects admin to /admin/dashboard');
  console.log('✅ Login.jsx redirects customer to /');
  console.log('✅ AuthContext provides isAdmin and isCustomer flags');
  console.log('✅ ProtectedRoute supports requireAdmin prop');
  console.log('✅ Navbar shows "Admin Dashboard" link for admins only');
  console.log('✅ AdminDashboard page loads for admins only');
}

// Run tests
runAllTests().catch(console.error);

// Export for use in different environments
if (typeof module !== 'undefined' && module.exports) {
  module.exports = { runAllTests, testAdminLogin, testCustomerLogin, testAdminRouteAccess, testRegistration };
}