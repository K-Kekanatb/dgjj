<?php

/**
 * RBAC Implementation Guide
 * 
 * This document outlines the Role-Based Access Control (RBAC) system
 * implemented in Pozi-Fyndar.
 */

/**
 * ROLES DEFINED:
 * - STUDENT: Regular user looking for properties
 * - OWNER: Property owner who can list properties
 * - ADMIN: Administrator with full access
 */

/**
 * AUTHORIZATION GATES (app/Providers/AppServiceProvider.php)
 * 
 * Usage in controllers/views:
 * 
 * @can('admin')
 *     This content is only visible to admins
 * @endcan
 * 
 * if (auth()->user()->can('admin')) {
 *     // Admin-only logic
 * }
 * 
 * Gate::authorize('verify-listings');
 */

/**
 * PROTECTED ROUTES with Middleware:
 * 
 * All admin routes are protected with 'auth' and 'admin' middleware:
 * - GET  /admin                               (view admin panel)
 * - PATCH /admin/listings/{id}/verify-toggle (verify/unverify listings)
 * - DELETE /admin/listings/{id}/delete        (delete listings)
 * - POST /admin/listings/clear-all            (clear all listings)
 * 
 * If a non-admin user tries to access these routes, they'll be redirected
 * with an "Unauthorized access" error message.
 */

/**
 * HEADER COMPONENTS with Role-Based Visibility:
 * 
 * 1. desktop-user-menu.blade.php:
 *    - Shows "Admin Panel" link only to users with @can('admin')
 * 
 * 2. layouts/app/header.blade.php:
 *    - Desktop navbar shows "Admin Panel" only to admins
 *    - Mobile sidebar shows "Admin Panel" only to admins
 * 
 * 3. components/role-based-header.blade.php (NEW):
 *    - Reusable component for displaying role-aware headers
 *    - Shows user's role badge with icon
 *    - Usage:
 *      <x-role-based-header 
 *          title="My Admin Page" 
 *          description="Manage all listings and users"
 *      />
 */

/**
 * SECURITY IMPLEMENTATION:
 * 
 * ✓ Middleware Protection: Admin routes require both authentication AND admin role
 * ✓ Gate Authorization: Reusable authorization logic via Gates
 * ✓ Header Visibility: Admin UI elements conditionally shown
 * ✓ Role Enforcement: Role check happens on every request to admin routes
 */

/**
 * EXAMPLE USAGE IN BLADE VIEWS:
 * 
 * Show admin-only content:
 * @can('admin')
 *     <a href="{{ route('admin') }}">Go to Admin Panel</a>
 * @endcan
 * 
 * Check multiple roles:
 * @can('manage-listings')
 *     <button>Manage Listings</button>
 * @endcan
 * 
 * Show role badge:
 * <x-role-based-header title="Dashboard" description="Welcome to your dashboard" />
 */

/**
 * ADDING NEW GATES:
 * 
 * In app/Providers/AppServiceProvider.php, add to defineAuthorizationGates():
 * 
 * Gate::define('custom-permission', function ($user) {
 *     return strtoupper($user->role) === 'DESIRED_ROLE';
 * });
 */
