<?php
namespace App\Filters;

use Illuminate\Http\Request;

class ApiFilter{
     protected $allowedParms = [
   
    ];

    protected $columnMap = [
      
    ];

    protected $operatorMap = [
       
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
                // Check if there's a mapped key (e.g., postalCode -> postal_code)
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

            // Handle array syntax (e.g., postalCode[gt]=30000) or direct value
            if(is_array($query)){
                foreach($operators as $operator){
                    if(isset($query[$operator])){
                        $eloQuery[] = [$column, $this->operatorMap[$operator], $query[$operator]];
                    }
                }
            } else {
                // Handle simple equality (e.g., postalCode=30000 or postal_code=30000)
                if(in_array('eq', $operators) && $query !== null){
                    $eloQuery[] = [$column, $this->operatorMap['eq'], $query];
                }
            }
         }
         
         return $eloQuery;
    }
}