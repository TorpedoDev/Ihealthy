<?php 
namespace App\trait;
use Illuminate\Http\Request;
trait modelTrait {


     
    public function convertStr(Request $request){

        // $sex = (string) $request->sex;
        // $age = (string) $request->age;
        // $cp = (string) $request->cp;
        // $trestbps = (string) $request->trestbps;
        // $chol = (string) $request->chol;
        // $fbs = (string) $request->fbs;
        // $restecg = (string) $request->restecg;
        // $thalach = (string) $request->thalach;
        // $exang = (string) $request->exang;
        // $oldpeak = (string) $request->oldpeak;
        // $slope = (string) $request->slope;
        // $ca = (string) $request->ca;
        // $thal = (string) $request->thal;
        // $target = (string) $request->target;

// $apiRequest =  $sex.",".$age.",".$cp.",".$trestbps.",".$chol.",".
//              $fbs.",".$restecg.",".$thalach.",".$exang.",".$oldpeak.",".
//               $slope.",".$ca.",".$thal;


$sex =  $request->sex;
$age =  $request->age;
$cp =  $request->cp;
$trestbps =  $request->trestbps;
$chol =  $request->chol;
$fbs =  $request->fbs;
$restecg = $request->restecg;
$thalach =  $request->thalach;
$exang =  $request->exang;
$oldpeak =  $request->oldpeak;
$slope =  $request->slope;
$ca =  $request->ca;
$thal =  $request->thal;
// $target =  $request->target;


   $data = [$sex , $age , $cp , $trestbps , $chol , $fbs , $restecg , $thalach , $exang , $oldpeak

            ,$slope , $ca , $thal];




     $apiRequest = implode(",",$data);

       


        return  $apiRequest;
    }
    //



}