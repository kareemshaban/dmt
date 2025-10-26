<?php

namespace App\Http\Controllers;

use App\Models\ClientAccount;
use App\Models\SafeBalance;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class ClientBalanceController extends Controller
{

    public function updateClientAccount($client_id , $credit , $debit)
    {
        try{
            $account = ClientAccount::where('client_id' , '=' , $client_id)->first();
            if($account){
                $account -> update([
                    'debit' => $account-> debit + $debit ,
                    'credit' => $account-> credit + $credit ,
                    'balance' => $account-> balance + $credit - $debit,
                    'user_upd' => Auth::user() -> id,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Client Account updated successfully.'
                ]);

            } else {
                ClientAccount::create([
                    'client_id' => $client_id,
                    'debit' => $debit , // عليه فلوس
                    'credit' => $credit, // له فلوس
                    'opening_balance_debit' => 0,
                    'opening_balance_credit' => 0,
                    'balance' => $credit - $debit,
                    'user_ins' => Auth::user() -> id,
                    'user_upd' => 0
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Client Account updated successfully.'
                ]);

            }

        } catch (QueryException $e){
            return response()->json([
                'success' => true,
                'message' => $e->getMessage()
            ]);
        }

    }

     public function updateSafeAccount($safe , $income , $outcome)
    {
        try{
           $balance = SafeBalance::where('safe_id' , $safe)->first();
            if($balance){
                $balance -> update([
                'income' => $balance -> income + $income ,
                'outcome' => $balance -> outcome + $outcome,
                'balance' => $balance -> balance + $income - $outcome,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Safe Account updated successfully.'
                ]);

            } else {
                SafeBalance::create([
                    'safe_id' => $$safe,
                    'opening_balance' => 0 , // عليه فلوس
                    'income' => $income,
                    'outcome' => $outcome,
                    'balance' => $income - $outcome,
                    'user_ins' => Auth::user() -> id,
                    'user_upd' => 0
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Client Account updated successfully.'
                ]);

            }

        } catch (QueryException $e){
            return response()->json([
                'success' => true,
                'message' => $e->getMessage()
            ]);
        }

    }


}
