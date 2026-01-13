<?php
namespace App\Filters\V1;
use App\Filters\ApiFilter;
use Illuminate\Http\Request;

//this file is for filtering customers based on query parameters
// e.g., /api/v1/customers?postalCode[gt]=30000&city=NewYork
class CustomersFilter extends ApiFilter{
     protected $allowedParms = [
    'name' => ['eq'],
    'type' => ['eq'],
    'email' => ['eq'],
    'city' => ['eq'],
    'state' => ['eq'],
    'address' => ['eq'],
    'postal_code' => ['eq','gt','lt']
    ];

    protected $columnMap = [
        'postalCode' => 'postal_code'
    ];

    protected $operatorMap = [
        'eq' => '=',
        'gt' => '>',
        'lt' => '<',
        'lte' => '<=',
        'gte' => '>='
        
    ];

 
}