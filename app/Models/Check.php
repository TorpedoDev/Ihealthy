<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Check extends Model
{
    use HasFactory;
   protected $fillable = [
    'patient_id', 'supervisor_id' , 'result' , 'cp' , 'trestbps' , 'chol' , 'fbs' , 'restecg' , 
    'thalach' , 'exang' , 'oldpeak' ,  'slope' , 'ca' , 'thal' , 'target' ,'age' , 'sex'
   ];


   public function user(){
    return $this->belongsTo(User::class , 'supervisor_id' , 'id');
   }

   public function patient(){

return $this->belongsTo(Patient::class , 'patient_id' , 'id');

   }



}
