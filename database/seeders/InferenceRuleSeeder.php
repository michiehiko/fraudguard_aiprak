<?php

namespace Database\Seeders;

use App\Models\InferenceRule;
use App\Models\User;
use Illuminate\Database\Seeder;

class InferenceRuleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $rules = [

            [
                'name'              => 'Massive Amount + Unknown Location',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 92.00,
                'conditions'        => [
                    ['field' => 'amount',   'operator' => '>',        'value' => '20000'],
                    ['field' => 'location', 'operator' => 'contains', 'value' => 'Unknown'],
                ],
            ],
            [
                'name'              => 'Foreign IP + High Amount',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 89.00,
                'conditions'        => [
                    ['field' => 'location', 'operator' => 'contains', 'value' => 'Unknown IP'],
                    ['field' => 'amount',   'operator' => '>',        'value' => '5000'],
                ],
            ],
            [
                'name'              => 'Suspicious History + Large Transfer',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 88.00,
                'conditions'        => [
                    ['field' => 'account_history',  'operator' => '==', 'value' => 'suspicious'],
                    ['field' => 'amount',            'operator' => '>',  'value' => '5000'],
                    ['field' => 'transaction_type',  'operator' => '==', 'value' => 'transfer'],
                ],
            ],
            [
                'name'              => 'Large Amount + Unknown Location',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 85.00,
                'conditions'        => [
                    ['field' => 'amount',   'operator' => '>',        'value' => '10000'],
                    ['field' => 'location', 'operator' => 'contains', 'value' => 'Unknown'],
                ],
            ],
            [
                'name'              => 'Overnight New Account Transfer',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 82.00,
                'conditions'        => [
                    ['field' => 'time_of_transaction', 'operator' => '<',  'value' => '05:00'],
                    ['field' => 'account_history',     'operator' => '==', 'value' => 'new'],
                    ['field' => 'transaction_type',    'operator' => '==', 'value' => 'transfer'],
                ],
            ],
            [
                'name'              => 'Suspicious History + Large Withdrawal',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 80.00,
                'conditions'        => [
                    ['field' => 'account_history',  'operator' => '==', 'value' => 'suspicious'],
                    ['field' => 'amount',            'operator' => '>',  'value' => '3000'],
                    ['field' => 'transaction_type',  'operator' => '==', 'value' => 'withdrawal'],
                ],
            ],
            [
                'name'              => 'Late Night New Account',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 79.00,
                'conditions'        => [
                    ['field' => 'time_of_transaction', 'operator' => '>=', 'value' => '22:00'],
                    ['field' => 'account_history',     'operator' => '==', 'value' => 'new'],
                ],
            ],
            [
                'name'              => 'Overnight New Account',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 78.00,
                'conditions'        => [
                    ['field' => 'time_of_transaction', 'operator' => '<',  'value' => '05:00'],
                    ['field' => 'account_history',     'operator' => '==', 'value' => 'new'],
                ],
            ],
            [
                'name'              => 'Very High Amount Transaction',
                'hypothesis'        => 'fraud',
                'confidence_weight' => 75.00,
                'conditions'        => [
                    ['field' => 'amount', 'operator' => '>', 'value' => '25000'],
                ],
            ],

            [
                'name'              => 'Moderate Amount + New Account',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 68.00,
                'conditions'        => [
                    ['field' => 'amount',          'operator' => '>',  'value' => '2000'],
                    ['field' => 'account_history', 'operator' => '==', 'value' => 'new'],
                ],
            ],
            [
                'name'              => 'New Account Large Withdrawal',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 65.00,
                'conditions'        => [
                    ['field' => 'account_history',  'operator' => '==', 'value' => 'new'],
                    ['field' => 'amount',            'operator' => '>',  'value' => '1500'],
                    ['field' => 'transaction_type',  'operator' => '==', 'value' => 'withdrawal'],
                ],
            ],
            [
                'name'              => 'Unknown Location + Withdrawal',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 64.00,
                'conditions'        => [
                    ['field' => 'location',         'operator' => 'contains', 'value' => 'Unknown'],
                    ['field' => 'transaction_type', 'operator' => '==',       'value' => 'withdrawal'],
                ],
            ],
            [
                'name'              => 'Overnight Unknown Location',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 63.00,
                'conditions'        => [
                    ['field' => 'time_of_transaction', 'operator' => '<',        'value' => '06:00'],
                    ['field' => 'location',             'operator' => 'contains', 'value' => 'Unknown'],
                ],
            ],
            [
                'name'              => 'New Account Transfer',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 62.00,
                'conditions'        => [
                    ['field' => 'account_history',  'operator' => '==', 'value' => 'new'],
                    ['field' => 'transaction_type', 'operator' => '==', 'value' => 'transfer'],
                ],
            ],
            [
                'name'              => 'Previous Suspicious Activity',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 60.00,
                'conditions'        => [
                    ['field' => 'account_history', 'operator' => '==', 'value' => 'suspicious'],
                ],
            ],
            [
                'name'              => 'Unknown Location + Transfer',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 58.00,
                'conditions'        => [
                    ['field' => 'location',         'operator' => 'contains', 'value' => 'Unknown'],
                    ['field' => 'transaction_type', 'operator' => '==',       'value' => 'transfer'],
                ],
            ],
            [
                'name'              => 'Suspicious History + Withdrawal',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 57.00,
                'conditions'        => [
                    ['field' => 'account_history',  'operator' => '==', 'value' => 'suspicious'],
                    ['field' => 'transaction_type', 'operator' => '==', 'value' => 'withdrawal'],
                ],
            ],
            [
                'name'              => 'Unknown Location Any Transaction',
                'hypothesis'        => 'suspicious',
                'confidence_weight' => 55.00,
                'conditions'        => [
                    ['field' => 'location', 'operator' => 'contains', 'value' => 'Unknown'],
                ],
            ],

            [
                'name'              => 'Small Amount + Normal History',
                'hypothesis'        => 'normal',
                'confidence_weight' => 90.00,
                'conditions'        => [
                    ['field' => 'amount',          'operator' => '<=', 'value' => '500'],
                    ['field' => 'account_history', 'operator' => '==', 'value' => 'normal'],
                ],
            ],
            [
                'name'              => 'Moderate Payment + Normal History',
                'hypothesis'        => 'normal',
                'confidence_weight' => 82.00,
                'conditions'        => [
                    ['field' => 'amount',           'operator' => '<=', 'value' => '3000'],
                    ['field' => 'account_history',  'operator' => '==', 'value' => 'normal'],
                    ['field' => 'transaction_type', 'operator' => '==', 'value' => 'payment'],
                ],
            ],
            [
                'name'              => 'Normal History Small Withdrawal',
                'hypothesis'        => 'normal',
                'confidence_weight' => 80.00,
                'conditions'        => [
                    ['field' => 'account_history',  'operator' => '==', 'value' => 'normal'],
                    ['field' => 'amount',            'operator' => '<=', 'value' => '1000'],
                    ['field' => 'transaction_type',  'operator' => '==', 'value' => 'withdrawal'],
                ],
            ],
            [
                'name'              => 'Normal History Reasonable Transfer',
                'hypothesis'        => 'normal',
                'confidence_weight' => 78.00,
                'conditions'        => [
                    ['field' => 'account_history',  'operator' => '==', 'value' => 'normal'],
                    ['field' => 'amount',            'operator' => '<=', 'value' => '5000'],
                    ['field' => 'transaction_type',  'operator' => '==', 'value' => 'transfer'],
                ],
            ],

        ];

        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        InferenceRule::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($rules as $rule) {
            InferenceRule::create(array_merge($rule, [
                'is_active'  => true,
                'created_by' => $admin?->id,
            ]));
        }
    }
}
