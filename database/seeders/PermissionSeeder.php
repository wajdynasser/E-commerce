<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // ✅ Users
            ['name' => 'view_users', 'description' => 'عرض المستخدمين'],
            ['name' => 'create_users', 'description' => 'إنشاء مستخدمين'],
            ['name' => 'edit_users', 'description' => 'تعديل المستخدمين'],
            ['name' => 'delete_users', 'description' => 'حذف المستخدمين'],
            ['name' => 'restore_users', 'description' => 'استعادة المستخدمين'],
            ['name' => 'force_delete_users', 'description' => 'حذف دائم للمستخدمين'],
            ['name' => 'toggle_active_users', 'description' => 'تفعيل / تعطيل المستخدم'],

            // ✅ Products
            ['name' => 'view_products', 'description' => 'عرض المنتجات'],
            ['name' => 'create_products', 'description' => 'إضافة منتجات'],
            ['name' => 'edit_products', 'description' => 'تعديل منتجات'],
            ['name' => 'delete_products', 'description' => 'حذف منتجات'],
            ['name' => 'restore_products', 'description' => 'استعادة منتجات'],
            ['name' => 'force_delete_products', 'description' => 'حذف نهائي للمنتجات'],

            // ✅ Categories
            ['name' => 'view_categories', 'description' => 'عرض الأقسام'],
            ['name' => 'create_categories', 'description' => 'إضافة أقسام'],
            ['name' => 'edit_categories', 'description' => 'تعديل أقسام'],
            ['name' => 'delete_categories', 'description' => 'حذف أقسام'],

            // ✅ Brands
            ['name' => 'view_brands', 'description' => 'عرض العلامات التجارية'],
            ['name' => 'create_brands', 'description' => 'إضافة علامات تجارية'],
            ['name' => 'edit_brands', 'description' => 'تعديل علامات تجارية'],
            ['name' => 'delete_brands', 'description' => 'حذف علامات تجارية'],

            // ✅ Sizes
            ['name' => 'view_sizes', 'description' => 'عرض المقاسات'],
            ['name' => 'create_sizes', 'description' => 'إضافة مقاسات'],
            ['name' => 'edit_sizes', 'description' => 'تعديل مقاسات'],
            ['name' => 'delete_sizes', 'description' => 'حذف مقاسات'],

            // ✅ Colors
            ['name' => 'view_colors', 'description' => 'عرض الألوان'],
            ['name' => 'create_colors', 'description' => 'إضافة ألوان'],
            ['name' => 'edit_colors', 'description' => 'تعديل ألوان'],
            ['name' => 'delete_colors', 'description' => 'حذف ألوان'],

            // ✅ Roles
            ['name' => 'view_roles', 'description' => 'عرض الأدوار'],
            ['name' => 'create_roles', 'description' => 'إضافة أدوار'],
            ['name' => 'edit_roles', 'description' => 'تعديل أدوار'],
            ['name' => 'delete_roles', 'description' => 'حذف أدوار'],

            // ✅ Permissions
            ['name' => 'view_permissions', 'description' => 'عرض الصلاحيات'],
            ['name' => 'create_permissions', 'description' => 'إضافة صلاحيات'],
            ['name' => 'edit_permissions', 'description' => 'تعديل صلاحيات'],
            ['name' => 'delete_permissions', 'description' => 'حذف صلاحيات'],

            // ✅ Images
            ['name' => 'delete_product_images', 'description' => 'حذف صور المنتجات'],

            // ✅ Variants
            ['name' => 'manage_product_variants', 'description' => 'إدارة المتغيرات (اللون - المقاس)'],

            // ✅ Discounts
            ['name' => 'view_discounts', 'description' => 'عرض الخصومات'],
            ['name' => 'create_discounts', 'description' => 'إضافة خصومات'],
            ['name' => 'edit_discounts', 'description' => 'تعديل خصومات'],
            ['name' => 'delete_discounts', 'description' => 'حذف خصومات'],

            // ✅ Trash views
            ['name' => 'view_trashed_products', 'description' => 'عرض المنتجات المحذوفة'],
            ['name' => 'view_trashed_users', 'description' => 'عرض المستخدمين المحذوفين'],
            ['name' => 'view_trashed_categories', 'description' => 'عرض الأقسام المحذوفة'],

            // ✅ Dashboard
            ['name' => 'view_dashboard', 'description' => 'الوصول إلى لوحة التحكم'],
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(['name' => $perm['name']], ['description' => $perm['description']]);
        }
    }
}
