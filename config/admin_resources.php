<?php

use App\Models\Admin;
use App\Models\Branch;
use App\Models\DepositMethod;
use App\Models\DpsPlan;
use App\Models\Faq;
use App\Models\FdrPlan;
use App\Models\LoanPlan;
use App\Models\OtherBank;
use App\Models\Page;
use App\Models\Testimonial;
use App\Models\TopupCountry;
use App\Models\TopupOperator;
use App\Models\WithdrawMethod;

/*
 | Each entry drives the generic admin CRUD screens (list / create / edit / delete).
 | field types: text, email, number, textarea, select, checkbox, password, url
 | column formats: text, money, active, date, percent, days
 */
$charges = [
    'min_amount' => ['type' => 'number', 'label' => 'Minimum amount', 'rules' => 'required|numeric|min:0'],
    'max_amount' => ['type' => 'number', 'label' => 'Maximum amount', 'rules' => 'required|numeric|gte:min_amount'],
    'fixed_charge' => ['type' => 'number', 'label' => 'Fixed charge', 'rules' => 'required|numeric|min:0'],
    'percent_charge' => ['type' => 'number', 'label' => 'Percent charge (%)', 'rules' => 'required|numeric|min:0|max:100'],
];

return [
    'deposit-methods' => [
        'model' => DepositMethod::class, 'title' => 'Deposit methods', 'singular' => 'deposit method', 'icon' => 'bi-box-arrow-in-down', 'group' => 'Funds',
        'columns' => [['name', 'Name'], ['min_amount', 'Min', 'money'], ['max_amount', 'Max', 'money'], ['fixed_charge', 'Fixed', 'money'], ['percent_charge', 'Percent', 'percent'], ['status', 'Status', 'active']],
        'fields' => ['name' => ['type' => 'text', 'rules' => 'required|string|max:120']] + $charges + [
            'instruction' => ['type' => 'textarea', 'label' => 'Payment instructions shown to the customer', 'rules' => 'nullable|string|max:5000', 'help' => 'Bank account details, mobile wallet number, reference to use, etc.'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
    'withdraw-methods' => [
        'model' => WithdrawMethod::class, 'title' => 'Withdraw methods', 'singular' => 'withdraw method', 'icon' => 'bi-box-arrow-up', 'group' => 'Funds',
        'columns' => [['name', 'Name'], ['min_amount', 'Min', 'money'], ['max_amount', 'Max', 'money'], ['fixed_charge', 'Fixed', 'money'], ['percent_charge', 'Percent', 'percent'], ['status', 'Status', 'active']],
        'fields' => ['name' => ['type' => 'text', 'rules' => 'required|string|max:120']] + $charges + [
            'account_label' => ['type' => 'text', 'label' => 'What the customer must provide', 'rules' => 'required|string|max:120', 'help' => 'e.g. “IBAN and account name”.'],
            'instruction' => ['type' => 'textarea', 'label' => 'Instructions', 'rules' => 'nullable|string|max:5000'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
    'other-banks' => [
        'model' => OtherBank::class, 'title' => 'Other banks', 'singular' => 'bank', 'icon' => 'bi-bank', 'group' => 'Transfers',
        'columns' => [['name', 'Bank'], ['min_limit', 'Min', 'money'], ['max_limit', 'Max', 'money'], ['daily_limit', 'Daily limit', 'money'], ['processing_time', 'Processing'], ['status', 'Status', 'active']],
        'fields' => [
            'name' => ['type' => 'text', 'rules' => 'required|string|max:120'],
            'min_limit' => ['type' => 'number', 'label' => 'Minimum per transfer', 'rules' => 'required|numeric|min:0'],
            'max_limit' => ['type' => 'number', 'label' => 'Maximum per transfer', 'rules' => 'required|numeric|gte:min_limit'],
            'daily_limit' => ['type' => 'number', 'label' => 'Daily maximum amount', 'rules' => 'required|numeric|min:0'],
            'monthly_limit' => ['type' => 'number', 'label' => 'Monthly maximum amount', 'rules' => 'required|numeric|min:0'],
            'daily_count' => ['type' => 'number', 'step' => 1, 'label' => 'Daily maximum transfers', 'rules' => 'required|integer|min:0'],
            'monthly_count' => ['type' => 'number', 'step' => 1, 'label' => 'Monthly maximum transfers', 'rules' => 'required|integer|min:0'],
            'fixed_charge' => ['type' => 'number', 'label' => 'Fixed charge', 'rules' => 'required|numeric|min:0'],
            'percent_charge' => ['type' => 'number', 'label' => 'Percent charge (%)', 'rules' => 'required|numeric|min:0|max:100'],
            'processing_time' => ['type' => 'text', 'rules' => 'required|string|max:120'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
    'fdr-plans' => [
        'model' => FdrPlan::class, 'title' => 'FDR plans', 'singular' => 'FDR plan', 'icon' => 'bi-safe', 'group' => 'Schemes',
        'columns' => [['name', 'Plan'], ['interest_rate', 'Profit rate', 'percent'], ['interval_days', 'Profit every', 'days'], ['locked_days', 'Lock-in', 'days'], ['min_amount', 'Min', 'money'], ['max_amount', 'Max', 'money'], ['status', 'Status', 'active']],
        'fields' => [
            'name' => ['type' => 'text', 'rules' => 'required|string|max:120'],
            'interest_rate' => ['type' => 'number', 'label' => 'Profit rate per interval (%)', 'rules' => 'required|numeric|min:0|max:1000'],
            'interval_days' => ['type' => 'number', 'step' => 1, 'label' => 'Pay profit every (days)', 'rules' => 'required|integer|min:1'],
            'locked_days' => ['type' => 'number', 'step' => 1, 'label' => 'Lock-in period (days)', 'rules' => 'required|integer|min:0'],
            'min_amount' => ['type' => 'number', 'label' => 'Minimum amount', 'rules' => 'required|numeric|min:0'],
            'max_amount' => ['type' => 'number', 'label' => 'Maximum amount', 'rules' => 'required|numeric|gte:min_amount'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
    'dps-plans' => [
        'model' => DpsPlan::class, 'title' => 'DPS plans', 'singular' => 'DPS plan', 'icon' => 'bi-piggy-bank', 'group' => 'Schemes',
        'columns' => [['name', 'Plan'], ['per_installment', 'Per installment', 'money'], ['interval_days', 'Every', 'days'], ['total_installment', 'Installments'], ['interest_rate', 'Interest', 'percent'], ['status', 'Status', 'active']],
        'fields' => [
            'name' => ['type' => 'text', 'rules' => 'required|string|max:120'],
            'per_installment' => ['type' => 'number', 'label' => 'Amount per installment', 'rules' => 'required|numeric|gt:0'],
            'interval_days' => ['type' => 'number', 'step' => 1, 'label' => 'Installment interval (days)', 'rules' => 'required|integer|min:1'],
            'total_installment' => ['type' => 'number', 'step' => 1, 'label' => 'Total installments', 'rules' => 'required|integer|min:1'],
            'interest_rate' => ['type' => 'number', 'label' => 'Interest on the total deposit at maturity (%)', 'rules' => 'required|numeric|min:0|max:1000'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
    'loan-plans' => [
        'model' => LoanPlan::class, 'title' => 'Loan plans', 'singular' => 'loan plan', 'icon' => 'bi-cash-coin', 'group' => 'Schemes',
        'columns' => [['name', 'Plan'], ['min_amount', 'Min', 'money'], ['max_amount', 'Max', 'money'], ['per_installment_percent', 'Installment', 'percent'], ['interval_days', 'Every', 'days'], ['total_installment', 'Installments'], ['status', 'Status', 'active']],
        'fields' => [
            'name' => ['type' => 'text', 'rules' => 'required|string|max:120'],
            'min_amount' => ['type' => 'number', 'label' => 'Minimum loan', 'rules' => 'required|numeric|min:0'],
            'max_amount' => ['type' => 'number', 'label' => 'Maximum loan', 'rules' => 'required|numeric|gte:min_amount'],
            'per_installment_percent' => ['type' => 'number', 'label' => 'Each installment as % of the loan', 'rules' => 'required|numeric|gt:0|max:100', 'help' => 'Total repayable = loan × this % × number of installments.'],
            'interval_days' => ['type' => 'number', 'step' => 1, 'label' => 'Installment interval (days)', 'rules' => 'required|integer|min:1'],
            'total_installment' => ['type' => 'number', 'step' => 1, 'label' => 'Total installments', 'rules' => 'required|integer|min:1'],
            'instruction' => ['type' => 'textarea', 'label' => 'Notes for staff reviewing applications', 'rules' => 'nullable|string|max:3000'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
    'topup-countries' => [
        'model' => TopupCountry::class, 'title' => 'Top up countries', 'singular' => 'country', 'icon' => 'bi-globe2', 'group' => 'Top up',
        'columns' => [['name', 'Country'], ['calling_code', 'Calling code'], ['status', 'Status', 'active']],
        'fields' => [
            'name' => ['type' => 'text', 'rules' => 'required|string|max:100'],
            'calling_code' => ['type' => 'text', 'label' => 'Calling code (digits only)', 'rules' => 'required|digits_between:1,5'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
    'topup-operators' => [
        'model' => TopupOperator::class, 'title' => 'Top up operators', 'singular' => 'operator', 'icon' => 'bi-phone', 'group' => 'Top up', 'with' => ['country'],
        'columns' => [['name', 'Operator'], ['country.name', 'Country'], ['type', 'Type'], ['min_amount', 'Min', 'money'], ['max_amount', 'Max', 'money'], ['status', 'Status', 'active']],
        'fields' => [
            'country_id' => ['type' => 'select', 'label' => 'Country', 'rules' => 'required|exists:topup_countries,id', 'model' => TopupCountry::class, 'option_label' => 'name'],
            'name' => ['type' => 'text', 'rules' => 'required|string|max:100'],
            'type' => ['type' => 'select', 'rules' => 'required|in:recharge,bundle,data,pin', 'options' => ['recharge' => 'Recharge', 'bundle' => 'Bundle', 'data' => 'Data', 'pin' => 'Pin']],
            'min_amount' => ['type' => 'number', 'label' => 'Minimum amount', 'rules' => 'required|numeric|min:0'],
            'max_amount' => ['type' => 'number', 'label' => 'Maximum amount', 'rules' => 'required|numeric|gte:min_amount'],
            'suggested_amounts' => ['type' => 'text', 'label' => 'Suggested amounts', 'rules' => 'nullable|regex:/^[0-9.,\s]*$/|max:120', 'help' => 'Comma separated, e.g. 5, 10, 20, 50'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
    'faqs' => [
        'model' => Faq::class, 'title' => 'FAQs', 'singular' => 'FAQ', 'icon' => 'bi-patch-question', 'group' => 'Content', 'order' => 'sort',
        'columns' => [['question', 'Question'], ['sort', 'Order'], ['status', 'Status', 'active']],
        'fields' => [
            'question' => ['type' => 'text', 'rules' => 'required|string|max:250'],
            'answer' => ['type' => 'textarea', 'rules' => 'required|string|max:5000'],
            'sort' => ['type' => 'number', 'step' => 1, 'label' => 'Display order', 'rules' => 'required|integer'],
            'status' => ['type' => 'checkbox', 'label' => 'Visible'],
        ],
    ],
    'testimonials' => [
        'model' => Testimonial::class, 'title' => 'Testimonials', 'singular' => 'testimonial', 'icon' => 'bi-chat-quote', 'group' => 'Content',
        'columns' => [['name', 'Name'], ['role', 'Role'], ['status', 'Status', 'active']],
        'fields' => [
            'name' => ['type' => 'text', 'rules' => 'required|string|max:100'],
            'role' => ['type' => 'text', 'rules' => 'nullable|string|max:100'],
            'quote' => ['type' => 'textarea', 'rules' => 'required|string|max:1000'],
            'status' => ['type' => 'checkbox', 'label' => 'Visible'],
        ],
    ],
    'branches' => [
        'model' => Branch::class, 'title' => 'Branches', 'singular' => 'branch', 'icon' => 'bi-geo-alt', 'group' => 'Content',
        'columns' => [['name', 'Branch'], ['address', 'Address'], ['phone', 'Phone'], ['routing_no', 'Routing no.'], ['status', 'Status', 'active']],
        'fields' => [
            'name' => ['type' => 'text', 'rules' => 'required|string|max:120'],
            'address' => ['type' => 'text', 'rules' => 'required|string|max:250'],
            'email' => ['type' => 'email', 'rules' => 'nullable|email|max:150'],
            'phone' => ['type' => 'text', 'rules' => 'nullable|string|max:40'],
            'routing_no' => ['type' => 'text', 'label' => 'Routing number', 'rules' => 'nullable|string|max:40'],
            'map_url' => ['type' => 'url', 'label' => 'Map embed URL', 'rules' => 'nullable|url|starts_with:https://|max:1000', 'help' => 'Google Maps → Share → Embed a map → copy the src address.'],
            'status' => ['type' => 'checkbox', 'label' => 'Visible'],
        ],
    ],
    'pages' => [
        'model' => Page::class, 'title' => 'Policy pages', 'singular' => 'page', 'icon' => 'bi-file-earmark-text', 'group' => 'Content', 'no_create' => true, 'no_delete' => true,
        'columns' => [['title', 'Page'], ['slug', 'URL'], ['updated_at', 'Updated', 'date']],
        'fields' => [
            'title' => ['type' => 'text', 'rules' => 'required|string|max:150'],
            'content' => ['type' => 'textarea', 'rows' => 16, 'rules' => 'required|string', 'help' => 'HTML is allowed (headings, paragraphs, lists). Only administrators can edit this.'],
        ],
    ],
    'staff' => [
        'model' => Admin::class, 'title' => 'Staff', 'singular' => 'staff member', 'icon' => 'bi-person-badge', 'group' => 'System', 'super' => true,
        'columns' => [['name', 'Name'], ['username', 'Username'], ['email', 'Email'], ['is_super', 'Super admin', 'yesno'], ['status', 'Status', 'active']],
        'fields' => [
            'name' => ['type' => 'text', 'rules' => 'required|string|max:100'],
            'username' => ['type' => 'text', 'rules' => 'required|alpha_dash|max:40|unique:admins,username,{id}'],
            'email' => ['type' => 'email', 'rules' => 'required|email|max:150|unique:admins,email,{id}'],
            'password' => ['type' => 'password', 'rules' => 'min:8', 'help' => 'Leave blank to keep the current password.'],
            'is_super' => ['type' => 'checkbox', 'label' => 'Super administrator (can change settings and manage staff)'],
            'status' => ['type' => 'checkbox', 'label' => 'Active'],
        ],
    ],
];
