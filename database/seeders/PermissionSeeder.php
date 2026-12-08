<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $permissions = [
            'POS' => 'header_nav',

            'Dashboard' => 'side_nav',
            'Supplier' => 'side_nav',
            'Product' => 'side_nav',
            'Sale' => 'side_nav',
            'Purchase' => 'side_nav',
            'Expense' => 'side_nav',
            'Customer' => 'side_nav',
            'Reports' => 'side_nav',
            'Settings' => 'side_nav',

            'Add Supplier' => 'supplier',
            'Show Supplier' => 'supplier',
            'Edit Supplier' =>  'supplier',

            'Add Product' => 'products',
            'Show Product' => 'products',
            'Edit Product' => 'products',
            'Show Barcode' => 'products',

            'Stock Adjustment' => 'stockadjustment',
            'Show History' => 'stockadjustment',
            'Show Management' => 'stockadjustment',
            'Add Management' => 'stockadjustment',
            'Sub Management' => 'stockadjustment',

            'Add Sale' => 'sale',
            'Show Sale' => 'sale',
            'Edit Sale' => 'sale',
            'Sale Return' => 'sale',
            'Sale Cancel' => 'sale',
            'Sale Print' => 'sale',
            'Sale Hold' => 'sale',

            'Show Salehold' => 'salehold',
            'Edit Salehold' => 'salehold',
            'Delete Salehold' => 'salehold',

            'Add Salereturn' => 'salereturn',
            'Show Salereturn' => 'salereturn',

            'Add Purchase' => 'purchase',
            'Show Purchase' => 'purchase',
            'Edit Purchase' => 'purchase',
            'Purchase Return' => 'purchase',

            'Add Purchase Return' => 'purchasereturn',
            'Show Purchase Return' => 'purchasereturn',

            'Add Expense' => 'expense',
            'Show Expense' => 'expense',
            'Edit Expense' => 'expense',

            'Add Customer' => 'customers',
            'Show Customer' => 'customers',
            'Edit Customer' => 'customers',

            'Login Logs Report' => 'reports',
            'Tracking Logs Report' => 'reports',
            'Customer Report' => 'reports',
            'Sales Report' => 'reports',
            'Sale Items Report' => 'reports',
            'Credit Debit Report' => 'reports',
            'Itemwise Report' => 'reports',
            'Categorywise Report' => 'reports',
            'Purchase Report' => 'reports',
            'Purchase Items Report' => 'reports',
            'Stock Credit Debit Report' => 'reports',
            'Current Stock Report' => 'reports',
            'Expense Report' => 'reports',

            'Product Category Setting' => 'settings',
            'UOM Setting' => 'settings',
            'Expense Category Setting' => 'settings',
            'Sale Cancel Master Setting' => 'settings',
            'Add User Setting' => 'settings',
            'Change Password Setting' => 'settings',
            'Add Role Setting' => 'settings',
            'Company Setting' => 'settings',
            'Email Setting' => 'settings',
            'Gateway Setting' => 'settings',
            'SMS Setting' => 'settings',
            'Theme Setting' => 'settings',
            'FCM Setting' => 'settings',
            'Currency Setting' => 'settings',
            'Timezone Setting' => 'settings',
            'POS Setting' => 'settings',
            'State Setting' => 'settings',
            'City Setting' => 'settings',
            'FAQ Setting' => 'settings',
            'Support Setting' => 'settings',
            'Alert Setting' => 'settings',
            'Push Notification Setting' => 'settings',

            'Add Product Category' => 'productcategory_settings',
            'Show Product Category' => 'productcategory_settings',
            'Edit Product Category' => 'productcategory_settings',

            'Add UOM' => 'uom_settings',
            'Show UOM' => 'uom_settings',
            'Edit UOM' => 'uom_settings',

            'Add Expense Category' => 'epxpensecategory_settings',
            'Show Expense Category' => 'epxpensecategory_settings',
            'Edit Expense Category' => 'epxpensecategory_settings',

            'Add Sale Cancel Master' => 'salecancelmaster_settings',
            'Show Sale Cancel Master' => 'salecancelmaster_settings',
            'Edit Sale Cancel Master' => 'salecancelmaster_settings',

            'Add User' => 'user_settings',
            'Show User' => 'user_settings',
            'Edit User' => 'user_settings',

            'Add Role' => 'role_settings',
            'Show Role' => 'role_settings',
            'Edit Role' => 'role_settings',
            'Add Permission' => 'role_settings',

            'Add Email' => 'email_settings',
            'Show Email' => 'email_settings',
            'Edit Email' => 'email_settings',

            'Add Gateway' => 'gateway_settings',
            'Show Gateway' => 'gateway_settings',
            'Edit Gateway' => 'gateway_settings',

            'Add SMS' => 'sms_settings',
            'Show SMS' => 'sms_settings',
            'Edit SMS' => 'sms_settings',

            'Add Theme' => 'theme_settings',
            'Show Theme' => 'theme_settings',
            'Edit Theme' => 'theme_settings',

            'Add FCM' => 'fcm_settings',
            'Show FCM' => 'fcm_settings',
            'Edit FCM' => 'fcm_settings',

            'Add Currency' => 'currency_settings',
            'Show Currency' => 'currency_settings',
            'Edit Currency' => 'currency_settings',

            'Add Timezone' => 'timezone_settings',
            'Show Timezone' => 'timezone_settings',
            'Edit Timezone' => 'timezone_settings',

            'Add State' => 'state_settings',
            'Show State' => 'state_settings',
            'Edit State' => 'state_settings',

            'Add City' => 'city_settings',
            'Show City' => 'city_settings',
            'Edit City' => 'city_settings',

            'Add FAQ' => 'faq_settings',
            'Show FAQ' => 'faq_settings',
            'Edit FAQ' => 'faq_settings',

            'Add Support' => 'support_settings',
            'Show Support' => 'support_settings',
            'Edit Support' => 'support_settings',

            'Add Alert' => 'alert_settings',
            'Show Alert' => 'alert_settings',
            'Edit Alert' => 'alert_settings',

            'Add Push Notification' => 'pushnotification_settings',
            'Show Push Notification' => 'pushnotification_settings',
            'Edit Push Notification' => 'pushnotification_settings',

        ];

        foreach ($permissions as $key => $value) {
            Permission::create(['name' => $key, 'permissionsheading' => $value, 'guard_name' => 'web']);
        }
    }
}
