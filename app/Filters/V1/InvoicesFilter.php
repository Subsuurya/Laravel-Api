<?php
namespace App\Filters\V1;
use App\Filters\ApiFilter;
use Illuminate\Http\Request;

//this file is for filtering invoices based on query parameters
// e.g., /api/v1/invoices?customerId=1&amount[gt]=1000&status=Paid

class InvoicesFilter extends ApiFilter{
    
    protected $allowedParms = [
        'customer_id' => ['eq'],
        'amount' => ['eq','gt','lt', 'lte', 'gte'],
        'status' => ['eq', 'neq'],
        'billed_date' => ['eq','gt','lt', 'lte', 'gte'],
        'paid_date' => ['eq','gt','lt', 'lte', 'gte'],
    ];

    protected $columnMap = [
        'customerId' => 'customer_id',
        'billedDate' => 'billed_date',
        'paidDate' => 'paid_date'
    ];

    protected $operatorMap = [
        'eq' => '=',
        'gt' => '>',
        'lt' => '<',
        'lte' => '<=',
        'gte' => '>=',
        'neq' => '!='
    ];

    public function transform(Request $request)
    {
         $eloQuery = [];

         foreach ($this->allowedParms as $parm => $operators){
            // Check if parameter exists in request (could be the key itself or a mapped key)
            $requestKey = null;
            $column = $parm;
            
            // First check if the param name itself exists in request
            if($request->has($parm)){
                $requestKey = $parm;
                $column = $this->columnMap[$parm] ?? $parm;
            } else {
                // Check if there's a mapped key (e.g., customerId -> customer_id)
                $mappedKey = array_search($parm, $this->columnMap);
                if($mappedKey && $request->has($mappedKey)){
                    $requestKey = $mappedKey;
                    $column = $parm; // Use the database column name
                }
            }

            if(!$requestKey){
               continue;
            }

            $query = $request->query($requestKey);

            // Handle array syntax (e.g., amount[gt]=1000) or direct value
            if(is_array($query)){
                foreach($operators as $operator){
                    if(isset($query[$operator])){
                        $eloQuery[] = [$column, $this->operatorMap[$operator], $query[$operator]];
                    }
                }
            } else {
                // Handle simple equality (e.g., status=Paid)
                if(in_array('eq', $operators) && $query !== null){
                    $eloQuery[] = [$column, $this->operatorMap['eq'], $query];
                }
            }
         }
         
         return $eloQuery;
    }
}